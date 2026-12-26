<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class StaffLogin extends Login
{
    public function getSubheading(): string|Htmlable|null
    {
        return parent::getSubheading() ?? 'Enter your staff email and password to continue.';
    }

    protected function getEmailFormComponent(): TextInput
    {
        return parent::getEmailFormComponent()
            ->placeholder('name@school.edu')
            ->autocomplete('username')
            ->autofocus(false);
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->icon(Heroicon::OutlinedArrowRight)
            ->iconPosition(IconPosition::After);
    }
}
