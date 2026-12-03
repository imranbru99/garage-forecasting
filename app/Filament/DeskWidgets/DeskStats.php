<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageForecastingRecord;
use App\Models\GarageForecastingParty;
use App\Models\GarageForecastingCash;
use App\Models\GarageForecastingCrew;
use App\Models\GarageForecastingSupply;
use App\Models\GarageForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Forecasting', (string) GarageForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Forecasting', (string) GarageForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerbarn', (string) GarageForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) GarageForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Forecasting', (string) GarageForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerbarn', (string) GarageForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
