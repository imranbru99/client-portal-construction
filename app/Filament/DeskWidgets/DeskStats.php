<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalConstructionRecord;
use App\Models\ClientPortalConstructionParty;
use App\Models\ClientPortalConstructionCash;
use App\Models\ClientPortalConstructionCrew;
use App\Models\ClientPortalConstructionSupply;
use App\Models\ClientPortalConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Construction', (string) ClientPortalConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Construction', (string) ClientPortalConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftyard', (string) ClientPortalConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) ClientPortalConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Construction', (string) ClientPortalConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftyard', (string) ClientPortalConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
