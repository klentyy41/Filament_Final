<header class="campus-dashboard-header">
    <div>
        <p class="campus-dashboard-date">
            <x-filament::icon icon="heroicon-o-calendar" aria-hidden="true" />
            <time datetime="{{ now()->toDateString() }}">{{ now()->format('l, F j') }}</time>
        </p>
        <h1>Dashboard</h1>
        <p>See what’s coming up and manage the spaces and people behind each event.</p>
        <a href="{{ \App\Filament\Resources\Events\EventResource::getUrl() }}" class="campus-hero-action">
            Manage events
            <x-filament::icon icon="heroicon-o-arrow-right" aria-hidden="true" />
        </a>
    </div>
</header>
