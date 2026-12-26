<x-filament-widgets::widget>
    <section class="campus-upcoming" aria-labelledby="campus-upcoming-heading">
        <header>
            <div>
                <h2 id="campus-upcoming-heading">On the schedule</h2>
                <p>Upcoming published events</p>
            </div>
        </header>

        @if ($events->isEmpty())
            <div class="campus-upcoming-empty">
                <x-filament::icon icon="heroicon-o-calendar-days" aria-hidden="true" />
                <p>No upcoming events</p>
                <span>Publish a future event to see it here.</span>
            </div>
        @else
            <ul class="campus-event-list">
                @foreach ($events as $event)
                    <li>
                        <time class="campus-event-date" datetime="{{ $event->starts_at->toIso8601String() }}">
                            <span>{{ $event->starts_at->format('M') }}</span>
                            <strong>{{ $event->starts_at->format('j') }}</strong>
                        </time>
                        <div class="campus-event-details">
                            <strong>{{ $event->name }}</strong>
                            <span>{{ $event->venue->name }} · {{ $event->starts_at->format('g:i A T') }}</span>
                        </div>
                        <span class="campus-event-format">{{ ucfirst($event->format) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-filament-widgets::widget>
