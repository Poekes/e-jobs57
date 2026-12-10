<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use App\Models\VisitorDailyStat;
use Database\Seeders\EjobsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(EjobsSeeder::class);
    }

    public function test_public_pages_include_tracking_hooks(): void
    {
        $job = JobListing::query()->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('name="csrf-token"', false);

        $this->get(route('lowongan.show', $job->slug))
            ->assertOk()
            ->assertSee('data-job-id="'.$job->id.'"', false);
    }

    public function test_analytics_endpoint_records_global_and_job_visits_independently(): void
    {
        $job = JobListing::query()->firstOrFail();

        // 1. Global visit only
        $this->postJson(route('analytics.visit'), [
            'track_global' => true,
            'job_id' => null,
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('visitor_daily_stats', [
            'scope_key' => 'global',
            'type' => 'global',
            'visits' => 1,
        ]);
        $this->assertSame(0, $job->fresh()->views_count);

        // 2. Subsequent job visit when global was already counted today
        $this->postJson(route('analytics.visit'), [
            'track_global' => false,
            'job_id' => $job->id,
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('visitor_daily_stats', [
            'scope_key' => 'global',
            'visits' => 1,
        ]);
        $this->assertDatabaseHas('visitor_daily_stats', [
            'scope_key' => 'job:'.$job->id,
            'type' => 'job',
            'job_listing_id' => $job->id,
            'visits' => 1,
        ]);
        $this->assertSame(1, $job->fresh()->views_count);

        // 3. Another day increments cleanly
        VisitorDailyStat::recordVisit('job', $job->id, now()->addDay()->toDateString());
        $this->assertSame(2, $job->fresh()->views_count);
    }

    public function test_admin_can_view_stats_button_dashboard_totals_and_job_stats_page(): void
    {
        $job = JobListing::query()->firstOrFail();
        VisitorDailyStat::recordVisit('global');
        VisitorDailyStat::recordVisit('job', $job->id);

        $this->get(route('admin.jobs.stats', $job))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Hari Ini')
            ->assertSee('Total Pengunjung')
            ->assertSee('Grafik Pengunjung Website Global')
            ->assertSee('Lowongan Paling Banyak Dilihat')
            ->assertSee('data-ejobs-chart="line"', false)
            ->assertSee('data-ejobs-chart="bar-horizontal"', false)
            ->assertDontSee('Lowongan Kerja Terbaru');

        $this->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertSee('Kunjungan')
            ->assertSee(route('admin.jobs.stats', $job), false)
            ->assertSee('Stats');

        $this->get(route('admin.jobs.stats', $job))
            ->assertOk()
            ->assertSee('Statistik Pengunjung: '.$job->title)
            ->assertSee('Grafik Pengunjung Harian')
            ->assertSee('data-ejobs-chart="line"', false)
            ->assertSee('Pengunjung Hari Ini')
            ->assertSee('7 Hari Terakhir')
            ->assertSee('Total Sepanjang Waktu');
    }
}
