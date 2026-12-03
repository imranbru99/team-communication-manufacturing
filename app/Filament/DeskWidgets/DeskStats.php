<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamCommunicationManufacturingRecord;
use App\Models\TeamCommunicationManufacturingParty;
use App\Models\TeamCommunicationManufacturingCash;
use App\Models\TeamCommunicationManufacturingCrew;
use App\Models\TeamCommunicationManufacturingSupply;
use App\Models\TeamCommunicationManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Team Communication Manufacturing', (string) TeamCommunicationManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Team Communication Manufacturing', (string) TeamCommunicationManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividhouse', (string) TeamCommunicationManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) TeamCommunicationManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Team Communication Manufacturing', (string) TeamCommunicationManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividhouse', (string) TeamCommunicationManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
