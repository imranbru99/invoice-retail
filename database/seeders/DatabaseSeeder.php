<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceRetailRecord;
use App\Models\InvoiceRetailParty;
use App\Models\InvoiceRetailCash;
use App\Models\InvoiceRetailCrew;
use App\Models\InvoiceRetailSupply;
use App\Models\InvoiceRetailDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Summitworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000060',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-retail.test'],
            [
                'name' => 'Elena Horvat Summitworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000000601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-retail.test'],
            [
                'name' => 'Jonas Silva Summitworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000000602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitworks',
            'legal_name' => 'Summitworks Invoice Retail',
            'tagline' => 'Invoice Retail in Dublin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '160 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000060',
            'company_email' => 'hello@invoice-retail.test',
            'whatsapp' => '35300000060',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'SUMM-0060',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceRetailRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Retail record 1 · Elena Horvat Summitworks · Summitworks'],
            [
                'invoice_no' => 'Invoice Retail record 1 · Elena Horvat Summitworks · Summitworks',
                'bill_to' => 'Dublin Bill to 1',
                'issued_on' => '2026-12-07',
                'tax_amount' => 1180.00,
                'shelf_price' => 1180.00,
                'approved_flag' => true
            ]
        );
        InvoiceRetailRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Retail record 2 · Jonas Silva Summitworks · Summitworks'],
            [
                'invoice_no' => 'Invoice Retail record 2 · Jonas Silva Summitworks · Summitworks',
                'bill_to' => 'Dublin Bill to 2',
                'issued_on' => '2026-12-08',
                'tax_amount' => 1204.00,
                'shelf_price' => 1204.00,
                'approved_flag' => false
            ]
        );
        InvoiceRetailRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Retail record 3 · Ines Horvat Summitworks · Summitworks'],
            [
                'invoice_no' => 'Invoice Retail record 3 · Ines Horvat Summitworks · Summitworks',
                'bill_to' => 'Dublin Bill to 3',
                'issued_on' => '2026-12-09',
                'tax_amount' => 1228.00,
                'shelf_price' => 1228.00,
                'approved_flag' => true
            ]
        );
        InvoiceRetailRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Retail record 4 · Hugo Silva Summitworks · Summitworks'],
            [
                'invoice_no' => 'Invoice Retail record 4 · Hugo Silva Summitworks · Summitworks',
                'bill_to' => 'Dublin Bill to 4',
                'issued_on' => '2026-12-10',
                'tax_amount' => 1252.00,
                'shelf_price' => 1252.00,
                'approved_flag' => false
            ]
        );
        InvoiceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Invoice Retail party 1 · Greta Horvat Summitworks · Summitworks'],
            [
                'shopper_name' => 'Invoice Retail party 1 · Greta Horvat Summitworks · Summitworks',
                'loyalty_code' => 'Dublin Loyalty code 1',
                'visit_count' => 62,
                'last_visit_on' => '2026-12-07',
                'open_balance' => 1191.00,
                'window_end' => '2026-12-07 08:15:00'
            ]
        );
        InvoiceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Invoice Retail party 2 · Luca Silva Summitworks · Summitworks'],
            [
                'shopper_name' => 'Invoice Retail party 2 · Luca Silva Summitworks · Summitworks',
                'loyalty_code' => 'Dublin Loyalty code 2',
                'visit_count' => 67,
                'last_visit_on' => '2026-12-08',
                'open_balance' => 1215.00,
                'window_end' => '2026-12-08 09:15:00'
            ]
        );
        InvoiceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Invoice Retail party 3 · Freya Horvat Summitworks · Summitworks'],
            [
                'shopper_name' => 'Invoice Retail party 3 · Freya Horvat Summitworks · Summitworks',
                'loyalty_code' => 'Dublin Loyalty code 3',
                'visit_count' => 72,
                'last_visit_on' => '2026-12-09',
                'open_balance' => 1239.00,
                'window_end' => '2026-12-09 10:15:00'
            ]
        );
        InvoiceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Invoice Retail party 4 · Mateo Silva Summitworks · Summitworks'],
            [
                'shopper_name' => 'Invoice Retail party 4 · Mateo Silva Summitworks · Summitworks',
                'loyalty_code' => 'Dublin Loyalty code 4',
                'visit_count' => 77,
                'last_visit_on' => '2026-12-10',
                'open_balance' => 1263.00,
                'window_end' => '2026-12-10 11:15:00'
            ]
        );
        InvoiceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Retail cash 1 · Clara Horvat Summitworks · Summitworks'],
            [
                'money_title' => 'Invoice Retail cash 1 · Clara Horvat Summitworks · Summitworks',
                'issued_on' => '2026-12-07',
                'net_amount' => 1202.00,
                'tax_amount' => 1202.00,
                'approved_flag' => true,
                'money_note' => 'Invoice Retail cash 1 · Clara Horvat Summitworks · Summitworks is a retail row for Summitworks in Dublin, Ireland. The amount on this row is 1202.00 EUR. It belongs on the Money · Summitworks book and is not reused by another application.'
            ]
        );
        InvoiceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Retail cash 2 · Soren Silva Summitworks · Summitworks'],
            [
                'money_title' => 'Invoice Retail cash 2 · Soren Silva Summitworks · Summitworks',
                'issued_on' => '2026-12-08',
                'net_amount' => 1226.00,
                'tax_amount' => 1226.00,
                'approved_flag' => false,
                'money_note' => 'Invoice Retail cash 2 · Soren Silva Summitworks · Summitworks is a retail row for Summitworks in Dublin, Ireland. The amount on this row is 1226.00 EUR. It belongs on the Money · Summitworks book and is not reused by another application.'
            ]
        );
        InvoiceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Retail cash 3 · Petra Horvat Summitworks · Summitworks'],
            [
                'money_title' => 'Invoice Retail cash 3 · Petra Horvat Summitworks · Summitworks',
                'issued_on' => '2026-12-09',
                'net_amount' => 1250.00,
                'tax_amount' => 1250.00,
                'approved_flag' => true,
                'money_note' => 'Invoice Retail cash 3 · Petra Horvat Summitworks · Summitworks is a retail row for Summitworks in Dublin, Ireland. The amount on this row is 1250.00 EUR. It belongs on the Money · Summitworks book and is not reused by another application.'
            ]
        );
        InvoiceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Retail cash 4 · Nolan Silva Summitworks · Summitworks'],
            [
                'money_title' => 'Invoice Retail cash 4 · Nolan Silva Summitworks · Summitworks',
                'issued_on' => '2026-12-10',
                'net_amount' => 1274.00,
                'tax_amount' => 1274.00,
                'approved_flag' => false,
                'money_note' => 'Invoice Retail cash 4 · Nolan Silva Summitworks · Summitworks is a retail row for Summitworks in Dublin, Ireland. The amount on this row is 1274.00 EUR. It belongs on the Money · Summitworks book and is not reused by another application.'
            ]
        );
        InvoiceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Retail crew 1 · Elena Horvat Summitworks · Summitworks'],
            [
                'crew_name' => 'Invoice Retail crew 1 · Elena Horvat Summitworks · Summitworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-07',
                'hours_week' => 62,
                'station_name' => 'Elena Horvat Summitworks',
                'overtime_ok' => true
            ]
        );
        InvoiceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Retail crew 2 · Jonas Silva Summitworks · Summitworks'],
            [
                'crew_name' => 'Invoice Retail crew 2 · Jonas Silva Summitworks · Summitworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-08',
                'hours_week' => 67,
                'station_name' => 'Jonas Silva Summitworks',
                'overtime_ok' => false
            ]
        );
        InvoiceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Retail crew 3 · Ines Horvat Summitworks · Summitworks'],
            [
                'crew_name' => 'Invoice Retail crew 3 · Ines Horvat Summitworks · Summitworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-09',
                'hours_week' => 72,
                'station_name' => 'Ines Horvat Summitworks',
                'overtime_ok' => true
            ]
        );
        InvoiceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Retail crew 4 · Hugo Silva Summitworks · Summitworks'],
            [
                'crew_name' => 'Invoice Retail crew 4 · Hugo Silva Summitworks · Summitworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-10',
                'hours_week' => 77,
                'station_name' => 'Hugo Silva Summitworks',
                'overtime_ok' => false
            ]
        );
        InvoiceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Retail supply 1 · Greta Horvat Summitworks · Summitworks'],
            [
                'supplier_name' => 'Invoice Retail supply 1 · Greta Horvat Summitworks · Summitworks',
                'sku_code' => 'Dublin Supplier SKU 1',
                'next_delivery' => '2026-12-07',
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        InvoiceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Retail supply 2 · Luca Silva Summitworks · Summitworks'],
            [
                'supplier_name' => 'Invoice Retail supply 2 · Luca Silva Summitworks · Summitworks',
                'sku_code' => 'Dublin Supplier SKU 2',
                'next_delivery' => '2026-12-08',
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        InvoiceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Retail supply 3 · Freya Horvat Summitworks · Summitworks'],
            [
                'supplier_name' => 'Invoice Retail supply 3 · Freya Horvat Summitworks · Summitworks',
                'sku_code' => 'Dublin Supplier SKU 3',
                'next_delivery' => '2026-12-09',
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        InvoiceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Retail supply 4 · Mateo Silva Summitworks · Summitworks'],
            [
                'supplier_name' => 'Invoice Retail supply 4 · Mateo Silva Summitworks · Summitworks',
                'sku_code' => 'Dublin Supplier SKU 4',
                'next_delivery' => '2026-12-10',
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        InvoiceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Retail diary 1 · Clara Horvat Summitworks · Summitworks'],
            [
                'entry_title' => 'Invoice Retail diary 1 · Clara Horvat Summitworks · Summitworks',
                'happened_at' => '2026-12-07 08:15:00',
                'severity' => 'info',
                'witness_name' => 'Clara Horvat Summitworks',
                'public_flag' => true,
                'next_step' => 'Dublin Next step 1'
            ]
        );
        InvoiceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Retail diary 2 · Soren Silva Summitworks · Summitworks'],
            [
                'entry_title' => 'Invoice Retail diary 2 · Soren Silva Summitworks · Summitworks',
                'happened_at' => '2026-12-08 09:15:00',
                'severity' => 'watch',
                'witness_name' => 'Soren Silva Summitworks',
                'public_flag' => false,
                'next_step' => 'Dublin Next step 2'
            ]
        );
        InvoiceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Retail diary 3 · Petra Horvat Summitworks · Summitworks'],
            [
                'entry_title' => 'Invoice Retail diary 3 · Petra Horvat Summitworks · Summitworks',
                'happened_at' => '2026-12-09 10:15:00',
                'severity' => 'act',
                'witness_name' => 'Petra Horvat Summitworks',
                'public_flag' => true,
                'next_step' => 'Dublin Next step 3'
            ]
        );
        InvoiceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Retail diary 4 · Nolan Silva Summitworks · Summitworks'],
            [
                'entry_title' => 'Invoice Retail diary 4 · Nolan Silva Summitworks · Summitworks',
                'happened_at' => '2026-12-10 11:15:00',
                'severity' => 'stop',
                'witness_name' => 'Nolan Silva Summitworks',
                'public_flag' => false,
                'next_step' => 'Dublin Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-retail-open'],
            [
                'title' => 'How Summitworks opens Invoice Retail',
                'excerpt' => 'Invoice Retail at Summitworks is how a Dublin shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Summitworks in Dublin runs Invoice Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-retail-monday'],
            [
                'title' => 'Invoice Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Invoice Retail, then Money · Summitworks, then Diary · Summitworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
