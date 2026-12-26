<?php

namespace App\Filament\Resources\Registrations;

use App\Filament\Resources\Registrations\Pages\ManageRegistrations;
use App\Models\Registration;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'attendee_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('event_id')->relationship('event', 'name')->searchable()->preload()->required(),
            TextInput::make('attendee_name')->required()->maxLength(255),
            TextInput::make('email')
                ->email()
                ->maxLength(255)
                ->required()
                ->unique(modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('event_id', $get('event_id'))),
            DatePicker::make('registered_on')->default(today())->maxDate(today())->required(),
            Toggle::make('checked_in'),
            Textarea::make('notes')->maxLength(2000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateDescription('Add the first attendee to an existing event.')
            ->defaultSort('registered_on', 'desc')
            ->columns([
                TextColumn::make('attendee_name')->weight(FontWeight::SemiBold)->label('Attendee')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('event.name')->label('Event')->searchable(),
                TextColumn::make('registered_on')->date()->sortable(),
                IconColumn::make('checked_in')->label('Checked in')->boolean(),
                TextColumn::make('created_at')->label('Added at')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRegistrations::route('/')];
    }
}
