<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationTrainingMaterialRecord;
use App\Models\EducationTrainingMaterialParty;
use App\Models\EducationTrainingMaterialCash;
use App\Models\EducationTrainingMaterialCrew;
use App\Models\EducationTrainingMaterialSupply;
use App\Models\EducationTrainingMaterialDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Training Material', (string) EducationTrainingMaterialRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Training Material', (string) EducationTrainingMaterialParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowroom', (string) EducationTrainingMaterialCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) EducationTrainingMaterialCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Training Material', (string) EducationTrainingMaterialSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowroom', (string) EducationTrainingMaterialDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
