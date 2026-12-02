<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FoodSafetyChecklistRecord;
use App\Models\FoodSafetyChecklistParty;
use App\Models\FoodSafetyChecklistCash;
use App\Models\FoodSafetyChecklistCrew;
use App\Models\FoodSafetyChecklistSupply;
use App\Models\FoodSafetyChecklistDiary;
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
                'name' => 'Quietdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000115',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@food-safety-checklist.test'],
            [
                'name' => 'Elena Silva Quietdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000001151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@food-safety-checklist.test'],
            [
                'name' => 'Jonas Horvat Quietdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000001152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietdesk',
            'legal_name' => 'Quietdesk Food Safety Checklist',
            'tagline' => 'Food Safety Checklist in Warsaw',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '215 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000115',
            'company_email' => 'hello@food-safety-checklist.test',
            'whatsapp' => '4800000115',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'QUIE-0115',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FoodSafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Food Safety Checklist record 1 · Elena Silva Quietdesk · Quietdesk'],
            [
                'checklist_name' => 'Food Safety Checklist record 1 · Elena Silva Quietdesk · Quietdesk',
                'site_name' => 'Elena Silva Quietdesk',
                'checked_at' => '2026-12-08 08:15:00',
                'hazard_note' => 'Food Safety Checklist record 1 · Elena Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2225.00 PLN. It belongs on the Food Safety Checklist book and is not reused by another application.',
                'fired_at' => '2026-12-08 08:15:00',
                'handler_name' => 'Elena Silva Quietdesk'
            ]
        );
        FoodSafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Food Safety Checklist record 2 · Jonas Horvat Quietdesk · Quietdesk'],
            [
                'checklist_name' => 'Food Safety Checklist record 2 · Jonas Horvat Quietdesk · Quietdesk',
                'site_name' => 'Jonas Horvat Quietdesk',
                'checked_at' => '2026-12-09 09:15:00',
                'hazard_note' => 'Food Safety Checklist record 2 · Jonas Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2249.00 PLN. It belongs on the Food Safety Checklist book and is not reused by another application.',
                'fired_at' => '2026-12-09 09:15:00',
                'handler_name' => 'Jonas Horvat Quietdesk'
            ]
        );
        FoodSafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Food Safety Checklist record 3 · Ines Silva Quietdesk · Quietdesk'],
            [
                'checklist_name' => 'Food Safety Checklist record 3 · Ines Silva Quietdesk · Quietdesk',
                'site_name' => 'Ines Silva Quietdesk',
                'checked_at' => '2026-12-10 10:15:00',
                'hazard_note' => 'Food Safety Checklist record 3 · Ines Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2273.00 PLN. It belongs on the Food Safety Checklist book and is not reused by another application.',
                'fired_at' => '2026-12-10 10:15:00',
                'handler_name' => 'Ines Silva Quietdesk'
            ]
        );
        FoodSafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Food Safety Checklist record 4 · Hugo Horvat Quietdesk · Quietdesk'],
            [
                'checklist_name' => 'Food Safety Checklist record 4 · Hugo Horvat Quietdesk · Quietdesk',
                'site_name' => 'Hugo Horvat Quietdesk',
                'checked_at' => '2026-12-11 11:15:00',
                'hazard_note' => 'Food Safety Checklist record 4 · Hugo Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2297.00 PLN. It belongs on the Food Safety Checklist book and is not reused by another application.',
                'fired_at' => '2026-12-11 11:15:00',
                'handler_name' => 'Hugo Horvat Quietdesk'
            ]
        );
        FoodSafetyChecklistParty::query()->updateOrCreate(
            ['guest_name' => 'Food Safety Checklist party 1 · Greta Silva Quietdesk · Quietdesk'],
            [
                'guest_name' => 'Food Safety Checklist party 1 · Greta Silva Quietdesk · Quietdesk',
                'favourite_dish' => 'Warsaw Favourite dish 1',
                'cover_count' => 27,
                'guest_note' => 'Food Safety Checklist party 1 · Greta Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2236.00 PLN. It belongs on the Accounts · Food Safety Checklist book and is not reused by another application.',
                'priority_band' => 'low',
                'approved_flag' => true
            ]
        );
        FoodSafetyChecklistParty::query()->updateOrCreate(
            ['guest_name' => 'Food Safety Checklist party 2 · Luca Horvat Quietdesk · Quietdesk'],
            [
                'guest_name' => 'Food Safety Checklist party 2 · Luca Horvat Quietdesk · Quietdesk',
                'favourite_dish' => 'Warsaw Favourite dish 2',
                'cover_count' => 32,
                'guest_note' => 'Food Safety Checklist party 2 · Luca Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2260.00 PLN. It belongs on the Accounts · Food Safety Checklist book and is not reused by another application.',
                'priority_band' => 'normal',
                'approved_flag' => false
            ]
        );
        FoodSafetyChecklistParty::query()->updateOrCreate(
            ['guest_name' => 'Food Safety Checklist party 3 · Freya Silva Quietdesk · Quietdesk'],
            [
                'guest_name' => 'Food Safety Checklist party 3 · Freya Silva Quietdesk · Quietdesk',
                'favourite_dish' => 'Warsaw Favourite dish 3',
                'cover_count' => 37,
                'guest_note' => 'Food Safety Checklist party 3 · Freya Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2284.00 PLN. It belongs on the Accounts · Food Safety Checklist book and is not reused by another application.',
                'priority_band' => 'high',
                'approved_flag' => true
            ]
        );
        FoodSafetyChecklistParty::query()->updateOrCreate(
            ['guest_name' => 'Food Safety Checklist party 4 · Mateo Horvat Quietdesk · Quietdesk'],
            [
                'guest_name' => 'Food Safety Checklist party 4 · Mateo Horvat Quietdesk · Quietdesk',
                'favourite_dish' => 'Warsaw Favourite dish 4',
                'cover_count' => 42,
                'guest_note' => 'Food Safety Checklist party 4 · Mateo Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2308.00 PLN. It belongs on the Accounts · Food Safety Checklist book and is not reused by another application.',
                'priority_band' => 'urgent',
                'approved_flag' => false
            ]
        );
        FoodSafetyChecklistCash::query()->updateOrCreate(
            ['money_title' => 'Food Safety Checklist cash 1 · Clara Silva Quietdesk · Quietdesk'],
            [
                'money_title' => 'Food Safety Checklist cash 1 · Clara Silva Quietdesk · Quietdesk',
                'due_on' => '2026-12-08',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true,
                'late_fee' => 2247.00,
                'money_note' => 'Food Safety Checklist cash 1 · Clara Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2247.00 PLN. It belongs on the Money · Quietdesk book and is not reused by another application.'
            ]
        );
        FoodSafetyChecklistCash::query()->updateOrCreate(
            ['money_title' => 'Food Safety Checklist cash 2 · Soren Horvat Quietdesk · Quietdesk'],
            [
                'money_title' => 'Food Safety Checklist cash 2 · Soren Horvat Quietdesk · Quietdesk',
                'due_on' => '2026-12-09',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false,
                'late_fee' => 2271.00,
                'money_note' => 'Food Safety Checklist cash 2 · Soren Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2271.00 PLN. It belongs on the Money · Quietdesk book and is not reused by another application.'
            ]
        );
        FoodSafetyChecklistCash::query()->updateOrCreate(
            ['money_title' => 'Food Safety Checklist cash 3 · Petra Silva Quietdesk · Quietdesk'],
            [
                'money_title' => 'Food Safety Checklist cash 3 · Petra Silva Quietdesk · Quietdesk',
                'due_on' => '2026-12-10',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'late_fee' => 2295.00,
                'money_note' => 'Food Safety Checklist cash 3 · Petra Silva Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2295.00 PLN. It belongs on the Money · Quietdesk book and is not reused by another application.'
            ]
        );
        FoodSafetyChecklistCash::query()->updateOrCreate(
            ['money_title' => 'Food Safety Checklist cash 4 · Nolan Horvat Quietdesk · Quietdesk'],
            [
                'money_title' => 'Food Safety Checklist cash 4 · Nolan Horvat Quietdesk · Quietdesk',
                'due_on' => '2026-12-11',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'late_fee' => 2319.00,
                'money_note' => 'Food Safety Checklist cash 4 · Nolan Horvat Quietdesk · Quietdesk is a restaurant row for Quietdesk in Warsaw, Poland. The amount on this row is 2319.00 PLN. It belongs on the Money · Quietdesk book and is not reused by another application.'
            ]
        );
        FoodSafetyChecklistCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Safety Checklist crew 1 · Elena Silva Quietdesk · Quietdesk'],
            [
                'crew_name' => 'Food Safety Checklist crew 1 · Elena Silva Quietdesk · Quietdesk',
                'phone_no' => 'Warsaw Phone 1',
                'hours_week' => 27,
                'active_crew' => true,
                'station_name' => 'Elena Silva Quietdesk',
                'skill_name' => 'Elena Silva Quietdesk'
            ]
        );
        FoodSafetyChecklistCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Safety Checklist crew 2 · Jonas Horvat Quietdesk · Quietdesk'],
            [
                'crew_name' => 'Food Safety Checklist crew 2 · Jonas Horvat Quietdesk · Quietdesk',
                'phone_no' => 'Warsaw Phone 2',
                'hours_week' => 32,
                'active_crew' => false,
                'station_name' => 'Jonas Horvat Quietdesk',
                'skill_name' => 'Jonas Horvat Quietdesk'
            ]
        );
        FoodSafetyChecklistCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Safety Checklist crew 3 · Ines Silva Quietdesk · Quietdesk'],
            [
                'crew_name' => 'Food Safety Checklist crew 3 · Ines Silva Quietdesk · Quietdesk',
                'phone_no' => 'Warsaw Phone 3',
                'hours_week' => 37,
                'active_crew' => true,
                'station_name' => 'Ines Silva Quietdesk',
                'skill_name' => 'Ines Silva Quietdesk'
            ]
        );
        FoodSafetyChecklistCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Safety Checklist crew 4 · Hugo Horvat Quietdesk · Quietdesk'],
            [
                'crew_name' => 'Food Safety Checklist crew 4 · Hugo Horvat Quietdesk · Quietdesk',
                'phone_no' => 'Warsaw Phone 4',
                'hours_week' => 42,
                'active_crew' => false,
                'station_name' => 'Hugo Horvat Quietdesk',
                'skill_name' => 'Hugo Horvat Quietdesk'
            ]
        );
        FoodSafetyChecklistSupply::query()->updateOrCreate(
            ['supplier_name' => 'Food Safety Checklist supply 1 · Greta Silva Quietdesk · Quietdesk'],
            [
                'supplier_name' => 'Food Safety Checklist supply 1 · Greta Silva Quietdesk · Quietdesk',
                'last_cost' => 2269.00,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Silva Quietdesk',
                'tax_number' => 'Warsaw Tax number 1'
            ]
        );
        FoodSafetyChecklistSupply::query()->updateOrCreate(
            ['supplier_name' => 'Food Safety Checklist supply 2 · Luca Horvat Quietdesk · Quietdesk'],
            [
                'supplier_name' => 'Food Safety Checklist supply 2 · Luca Horvat Quietdesk · Quietdesk',
                'last_cost' => 2293.00,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Horvat Quietdesk',
                'tax_number' => 'Warsaw Tax number 2'
            ]
        );
        FoodSafetyChecklistSupply::query()->updateOrCreate(
            ['supplier_name' => 'Food Safety Checklist supply 3 · Freya Silva Quietdesk · Quietdesk'],
            [
                'supplier_name' => 'Food Safety Checklist supply 3 · Freya Silva Quietdesk · Quietdesk',
                'last_cost' => 2317.00,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Silva Quietdesk',
                'tax_number' => 'Warsaw Tax number 3'
            ]
        );
        FoodSafetyChecklistSupply::query()->updateOrCreate(
            ['supplier_name' => 'Food Safety Checklist supply 4 · Mateo Horvat Quietdesk · Quietdesk'],
            [
                'supplier_name' => 'Food Safety Checklist supply 4 · Mateo Horvat Quietdesk · Quietdesk',
                'last_cost' => 2341.00,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Horvat Quietdesk',
                'tax_number' => 'Warsaw Tax number 4'
            ]
        );
        FoodSafetyChecklistDiary::query()->updateOrCreate(
            ['entry_title' => 'Food Safety Checklist diary 1 · Clara Silva Quietdesk · Quietdesk'],
            [
                'entry_title' => 'Food Safety Checklist diary 1 · Clara Silva Quietdesk · Quietdesk',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => true,
                'witness_name' => 'Clara Silva Quietdesk',
                'attachment_ref' => 'Warsaw File reference 1',
                'next_step' => 'Warsaw Next step 1'
            ]
        );
        FoodSafetyChecklistDiary::query()->updateOrCreate(
            ['entry_title' => 'Food Safety Checklist diary 2 · Soren Horvat Quietdesk · Quietdesk'],
            [
                'entry_title' => 'Food Safety Checklist diary 2 · Soren Horvat Quietdesk · Quietdesk',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => false,
                'witness_name' => 'Soren Horvat Quietdesk',
                'attachment_ref' => 'Warsaw File reference 2',
                'next_step' => 'Warsaw Next step 2'
            ]
        );
        FoodSafetyChecklistDiary::query()->updateOrCreate(
            ['entry_title' => 'Food Safety Checklist diary 3 · Petra Silva Quietdesk · Quietdesk'],
            [
                'entry_title' => 'Food Safety Checklist diary 3 · Petra Silva Quietdesk · Quietdesk',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => true,
                'witness_name' => 'Petra Silva Quietdesk',
                'attachment_ref' => 'Warsaw File reference 3',
                'next_step' => 'Warsaw Next step 3'
            ]
        );
        FoodSafetyChecklistDiary::query()->updateOrCreate(
            ['entry_title' => 'Food Safety Checklist diary 4 · Nolan Horvat Quietdesk · Quietdesk'],
            [
                'entry_title' => 'Food Safety Checklist diary 4 · Nolan Horvat Quietdesk · Quietdesk',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => false,
                'witness_name' => 'Nolan Horvat Quietdesk',
                'attachment_ref' => 'Warsaw File reference 4',
                'next_step' => 'Warsaw Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'food-safety-checklist-open'],
            [
                'title' => 'How Quietdesk opens Food Safety Checklist',
                'excerpt' => 'Quietdesk keeps Food Safety Checklist on one screen so a restaurant team in Warsaw can see jobs, stock, and cash together.',
                'body' => 'Quietdesk in Warsaw runs Food Safety Checklist from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'food-safety-checklist-monday'],
            [
                'title' => 'Food Safety Checklist Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Food Safety Checklist, then Money · Quietdesk, then Diary · Quietdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
