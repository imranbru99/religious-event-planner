<?php

namespace App\Filament\DeskWidgets;

use App\Models\HolyEvent;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Events', (string) HolyEvent::query()->count())
                ->description('Holydates')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Multi-faith')
                ->color('success'),
        ];
    }
}
