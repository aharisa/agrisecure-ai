<x-app-layout>

<div class="space-y-6">

    {{-- Hero --}}
    @include('dashboard.hero')

    {{-- Statistics --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">

        @include('dashboard.stat-card')

    </div>

    {{-- Weather + AI --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        @include('dashboard.weather-card')

        @include('dashboard.ai-card')

    </div>

    {{-- Quick Actions --}}
    @include('dashboard.quick-actions')

    {{-- Live Scanner --}}
    @include('dashboard.scanner-card')

    {{-- Recent Farms & Crops --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        @include('dashboard.recent-farms')

        @include('dashboard.recent-crops')

    </div>

    {{-- Analytics --}}
    @include('dashboard.analytics')

    {{-- Notifications --}}
    @include('dashboard.notifications')

    {{-- Scan History --}}
    @include('dashboard.scan-history')

</div>

</x-app-layout>