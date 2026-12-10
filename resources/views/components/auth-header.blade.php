@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center gap-1.5">
    <h1 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $title }}</h1>
    <p class="text-sm text-slate-500 dark:text-zinc-400">{{ $description }}</p>
</div>
