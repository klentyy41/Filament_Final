<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255)->unique(),
            TextInput::make('password')
                ->password()
                ->revealable()
                ->formatStateUsing(fn (): null => null)
                ->required(fn (string $operation): bool => $operation === 'create')
                ->minLength(12)
                ->maxLength(72)
                ->saved(fn (?string $state): bool => filled($state))
                ->helperText(fn (string $operation): string => $operation === 'edit'
                    ? 'Leave blank to keep the current password.'
                    : 'Use at least 12 characters.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateDescription('Add a staff account so an organizer can sign in.')
            ->defaultSort('name')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->weight(FontWeight::SemiBold)->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('organized_events_count')->label('Organized events')->counts('organizedEvents')->sortable(),
                TextColumn::make('created_at')->label('Joined')->dateTime()->sortable(),
                TextColumn::make('updated_at')->label('Last updated')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->authorize(fn (User $record): bool => auth()->id() !== $record->getKey()
                        && $record->organizedEvents()->doesntExist()),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
