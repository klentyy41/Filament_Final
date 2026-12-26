<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Registrations\RegistrationResource;
use App\Filament\Resources\Venues\VenueResource;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Venue;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CampusOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $upcomingEvents = Event::where('starts_at', '>=', now())
            ->where('is_published', true)
            ->count();

        return [
            Stat::make('Upcoming events', $upcomingEvents)
                ->icon(Heroicon::OutlinedCalendarDays)
                ->description('Published on the schedule')
                ->url(EventResource::getUrl()),
            Stat::make('Venues', Venue::count())
                ->icon(Heroicon::OutlinedMapPin)
                ->description('Manage campus spaces')
                ->url(VenueResource::getUrl()),
            Stat::make('Registrations', Registration::count())
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->description('Review attendees and check-ins')
                ->url(RegistrationResource::getUrl()),
        ];
    }
}
