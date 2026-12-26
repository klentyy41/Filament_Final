<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\ManageEvents;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            Radio::make('format')->options([
                'workshop' => 'Workshop',
                'talk' => 'Talk',
                'social' => 'Social',
                'other' => 'Other',
            ])->default('workshop')->required(),
            Select::make('venue_id')->relationship('venue', 'name')->searchable()->preload()->required(),
            Select::make('organizer_id')->relationship('organizer', 'name')->searchable()->preload()->required(),
            DateTimePicker::make('starts_at')->label('Starts at (UTC)')->seconds(false)->required(),
            Toggle::make('is_published')->label('Published'),
            Textarea::make('description')->maxLength(2000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateDescription('Create an event after adding a venue and an organizer.')
            ->defaultSort('starts_at')
            ->columns([
                TextColumn::make('name')->weight(FontWeight::SemiBold)->searchable()->sortable(),
                TextColumn::make('venue.name')->label('Venue')->searchable(),
                TextColumn::make('organizer.name')->label('Organizer')->searchable(),
                TextColumn::make('starts_at')->label('Starts at')->dateTime()->sortable(),
                TextColumn::make('format')->badge()->formatStateUsing(fn (string $state): string => ucfirst($state)),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('registrations_count')->label('Registrations')->counts('registrations')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->authorize(fn (Event $record): bool => $record->registrations()->doesntExist()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEvents::route('/'),
        ];
    }
}
