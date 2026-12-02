<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Team tasks', (string) TeamTask::query()->count())
                ->description('Teamtask records')
                ->color('primary'),
        ];
    }
}
