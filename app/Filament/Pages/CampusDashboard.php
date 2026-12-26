<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard;
use Illuminate\Contracts\View\View;

class CampusDashboard extends Dashboard
{
    public function getHeader(): ?View
    {
        return view('filament.campus.dashboard-header');
    }
}
