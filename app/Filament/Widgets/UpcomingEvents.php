<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Widgets\Widget;

class UpcomingEvents extends Widget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected string $view = 'filament.campus.upcoming-events';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'events' => Event::query()
                ->with('venue')
                ->where('is_published', true)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get(),
        ];
    }
}
