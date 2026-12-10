@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="E-JOBS57" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-white border border-slate-200 overflow-hidden p-0.5">
            <img src="{{ asset('images/logo.png') }}" alt="Logo E-JOBS57" class="h-full w-full object-contain">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="E-JOBS57" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-white border border-slate-200 overflow-hidden p-0.5">
            <img src="{{ asset('images/logo.png') }}" alt="Logo E-JOBS57" class="h-full w-full object-contain">
        </x-slot>
    </flux:brand>
@endif
