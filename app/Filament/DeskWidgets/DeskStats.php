<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceRetailRecord;
use App\Models\InvoiceRetailParty;
use App\Models\InvoiceRetailCash;
use App\Models\InvoiceRetailCrew;
use App\Models\InvoiceRetailSupply;
use App\Models\InvoiceRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Retail', (string) InvoiceRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Retail', (string) InvoiceRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitworks', (string) InvoiceRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) InvoiceRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Retail', (string) InvoiceRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitworks', (string) InvoiceRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
