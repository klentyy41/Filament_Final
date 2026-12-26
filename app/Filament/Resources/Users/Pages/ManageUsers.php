<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    public function getSubheading(): string
    {
        return 'Manage staff accounts and see how many events each person organizes.';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
