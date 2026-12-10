import {
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    Filler,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

Chart.register(
    LineController,
    LineElement,
    PointElement,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Filler,
    Tooltip
);

export function initAdminCharts() {
    const canvases = document.querySelectorAll('canvas[data-ejobs-chart]');
    if (canvases.length === 0) {
        return;
    }

    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(15, 23, 42, 0.06)';
    const tickColor = isDark ? '#a1a1aa' : '#64748b';

    canvases.forEach((canvas) => {
        if (canvas._ejobsChart) {
            canvas._ejobsChart.destroy();
            canvas._ejobsChart = null;
        }

        const type = canvas.dataset.ejobsChart;
        let labels = [];
        let values = [];

        try {
            labels = JSON.parse(canvas.dataset.chartLabels || '[]');
            values = JSON.parse(canvas.dataset.chartValues || '[]');
        } catch {
            return;
        }

        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        if (type === 'line') {
            const gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement?.clientHeight || 260);
            gradient.addColorStop(0, 'rgba(23, 74, 139, 0.24)');
            gradient.addColorStop(1, 'rgba(23, 74, 139, 0.0)');

            canvas._ejobsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Pengunjung',
                            data: values,
                            borderColor: '#174A8B',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#174A8B',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 1.5,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctxItem) => ` ${ctxItem.parsed.y} pengunjung`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: tickColor, maxRotation: 0, autoSkip: true, maxTicksLimit: 8 },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: { color: tickColor, precision: 0 },
                        },
                    },
                },
            });
            return;
        }

        if (type === 'bar-horizontal') {
            const isSmall = window.innerWidth < 640;
            const shortLabels = labels.map((lbl) =>
                isSmall && lbl.length > 16 ? `${lbl.slice(0, 15)}…` : lbl
            );
            const colors = values.map((_, idx) => (idx === 0 ? '#D62828' : '#174A8B'));

            canvas._ejobsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: shortLabels,
                    datasets: [
                        {
                            label: 'Kunjungan',
                            data: values,
                            backgroundColor: colors,
                            borderRadius: 6,
                            barThickness: isSmall ? 16 : 20,
                        },
                    ],
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => labels[items[0]?.dataIndex ?? 0] || '',
                                label: (ctxItem) => ` ${ctxItem.parsed.x} pengunjung`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: { color: tickColor, precision: 0, font: { size: isSmall ? 11 : 12 } },
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: tickColor, font: { size: isSmall ? 11 : 12 } },
                        },
                    },
                },
            });
        }
    });
}
