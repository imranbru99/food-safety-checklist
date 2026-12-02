<?php

namespace App\Filament\DeskWidgets;

use App\Models\FoodSafetyChecklistRecord;
use App\Models\FoodSafetyChecklistParty;
use App\Models\FoodSafetyChecklistCash;
use App\Models\FoodSafetyChecklistCrew;
use App\Models\FoodSafetyChecklistSupply;
use App\Models\FoodSafetyChecklistDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Food Safety Checklist', (string) FoodSafetyChecklistRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Food Safety Checklist', (string) FoodSafetyChecklistParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietdesk', (string) FoodSafetyChecklistCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) FoodSafetyChecklistCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Food Safety Checklist', (string) FoodSafetyChecklistSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietdesk', (string) FoodSafetyChecklistDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
