<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageRegistrations extends ManageRecords
{
    protected static string $resource = RegistrationResource::class;

    public function getSubheading(): string
    {
        return 'Manage attendees and check them in when they arrive.';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
