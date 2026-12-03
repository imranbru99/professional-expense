<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalExpenseRecord;
use App\Models\ProfessionalExpenseParty;
use App\Models\ProfessionalExpenseCash;
use App\Models\ProfessionalExpenseCrew;
use App\Models\ProfessionalExpenseSupply;
use App\Models\ProfessionalExpenseDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Expense', (string) ProfessionalExpenseRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Expense', (string) ProfessionalExpenseParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredfield', (string) ProfessionalExpenseCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) ProfessionalExpenseCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Expense', (string) ProfessionalExpenseSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredfield', (string) ProfessionalExpenseDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
