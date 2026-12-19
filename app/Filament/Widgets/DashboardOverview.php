<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardOverview extends StatsOverviewWidget
{
    protected static ?string $title = 'Dashboard';
    public function getTitle(): string
    {
        return __('dashboard.title');
    }

    public function getColumns(): int | array
    {
        return 12;
    }
}
