<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageForecastingRecord;
use App\Models\GarageForecastingParty;
use App\Models\GarageForecastingCash;
use App\Models\GarageForecastingCrew;
use App\Models\GarageForecastingSupply;
use App\Models\GarageForecastingDiary;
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
                'name' => 'Pioneerbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000770',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-forecasting.test'],
            [
                'name' => 'Amara Boateng Pioneerbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000007701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-forecasting.test'],
            [
                'name' => 'Chika Osei Pioneerbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000007702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerbarn',
            'legal_name' => 'Pioneerbarn Garage Forecasting',
            'tagline' => 'Garage Forecasting in Addis Ababa',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '870 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000770',
            'company_email' => 'hello@garage-forecasting.test',
            'whatsapp' => '25100000770',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'PION-0770',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageForecastingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Forecasting record 1 · Amara Boateng Pioneerbarn · Pioneerbarn'],
            [
                'job_card' => 'Garage Forecasting record 1 · Amara Boateng Pioneerbarn · Pioneerbarn',
                'plate_no' => 'Addis Ababa Plate 1',
                'due_on' => '2026-12-15',
                'window_end' => '2026-12-15 08:15:00',
                'source_name' => 'Amara Boateng Pioneerbarn',
                'sequence_no' => 52
            ]
        );
        GarageForecastingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Forecasting record 2 · Chika Osei Pioneerbarn · Pioneerbarn'],
            [
                'job_card' => 'Garage Forecasting record 2 · Chika Osei Pioneerbarn · Pioneerbarn',
                'plate_no' => 'Addis Ababa Plate 2',
                'due_on' => '2026-12-16',
                'window_end' => '2026-12-16 09:15:00',
                'source_name' => 'Chika Osei Pioneerbarn',
                'sequence_no' => 57
            ]
        );
        GarageForecastingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Forecasting record 3 · Kwame Boateng Pioneerbarn · Pioneerbarn'],
            [
                'job_card' => 'Garage Forecasting record 3 · Kwame Boateng Pioneerbarn · Pioneerbarn',
                'plate_no' => 'Addis Ababa Plate 3',
                'due_on' => '2026-12-17',
                'window_end' => '2026-12-17 10:15:00',
                'source_name' => 'Kwame Boateng Pioneerbarn',
                'sequence_no' => 62
            ]
        );
        GarageForecastingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Forecasting record 4 · Amina Osei Pioneerbarn · Pioneerbarn'],
            [
                'job_card' => 'Garage Forecasting record 4 · Amina Osei Pioneerbarn · Pioneerbarn',
                'plate_no' => 'Addis Ababa Plate 4',
                'due_on' => '2026-12-18',
                'window_end' => '2026-12-18 11:15:00',
                'source_name' => 'Amina Osei Pioneerbarn',
                'sequence_no' => 67
            ]
        );
        GarageForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Forecasting party 1 · Jelani Boateng Pioneerbarn · Pioneerbarn'],
            [
                'account_name' => 'Garage Forecasting party 1 · Jelani Boateng Pioneerbarn · Pioneerbarn',
                'contact_name' => 'Jelani Boateng Pioneerbarn',
                'priority_band' => 'low',
                'channel_name' => 'Jelani Boateng Pioneerbarn',
                'balance_due' => 281.00,
                'source_name' => 'Jelani Boateng Pioneerbarn'
            ]
        );
        GarageForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Forecasting party 2 · Zuri Osei Pioneerbarn · Pioneerbarn'],
            [
                'account_name' => 'Garage Forecasting party 2 · Zuri Osei Pioneerbarn · Pioneerbarn',
                'contact_name' => 'Zuri Osei Pioneerbarn',
                'priority_band' => 'normal',
                'channel_name' => 'Zuri Osei Pioneerbarn',
                'balance_due' => 305.00,
                'source_name' => 'Zuri Osei Pioneerbarn'
            ]
        );
        GarageForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Forecasting party 3 · Kofi Boateng Pioneerbarn · Pioneerbarn'],
            [
                'account_name' => 'Garage Forecasting party 3 · Kofi Boateng Pioneerbarn · Pioneerbarn',
                'contact_name' => 'Kofi Boateng Pioneerbarn',
                'priority_band' => 'high',
                'channel_name' => 'Kofi Boateng Pioneerbarn',
                'balance_due' => 329.00,
                'source_name' => 'Kofi Boateng Pioneerbarn'
            ]
        );
        GarageForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Forecasting party 4 · Ayo Osei Pioneerbarn · Pioneerbarn'],
            [
                'account_name' => 'Garage Forecasting party 4 · Ayo Osei Pioneerbarn · Pioneerbarn',
                'contact_name' => 'Ayo Osei Pioneerbarn',
                'priority_band' => 'urgent',
                'channel_name' => 'Ayo Osei Pioneerbarn',
                'balance_due' => 353.00,
                'source_name' => 'Ayo Osei Pioneerbarn'
            ]
        );
        GarageForecastingCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Forecasting cash 1 · Imani Boateng Pioneerbarn · Pioneerbarn'],
            [
                'currency_code' => 'Garage Forecasting cash 1 · Imani Boateng Pioneerbarn · Pioneerbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'paid_amount' => 292.00,
                'money_state' => 'draft'
            ]
        );
        GarageForecastingCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Forecasting cash 2 · Thabo Osei Pioneerbarn · Pioneerbarn'],
            [
                'currency_code' => 'Garage Forecasting cash 2 · Thabo Osei Pioneerbarn · Pioneerbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'paid_amount' => 316.00,
                'money_state' => 'sent'
            ]
        );
        GarageForecastingCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Forecasting cash 3 · Nia Boateng Pioneerbarn · Pioneerbarn'],
            [
                'currency_code' => 'Garage Forecasting cash 3 · Nia Boateng Pioneerbarn · Pioneerbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'paid_amount' => 340.00,
                'money_state' => 'partial'
            ]
        );
        GarageForecastingCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Forecasting cash 4 · Sefu Osei Pioneerbarn · Pioneerbarn'],
            [
                'currency_code' => 'Garage Forecasting cash 4 · Sefu Osei Pioneerbarn · Pioneerbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'paid_amount' => 364.00,
                'money_state' => 'paid'
            ]
        );
        GarageForecastingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Forecasting crew 1 · Amara Boateng Pioneerbarn · Pioneerbarn'],
            [
                'station_name' => 'Garage Forecasting crew 1 · Amara Boateng Pioneerbarn · Pioneerbarn',
                'overtime_ok' => true,
                'crew_note' => 'Garage Forecasting crew 1 · Amara Boateng Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 303.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amara Boateng Pioneerbarn',
                'shift_name' => 'open',
                'hourly_rate' => 303.00
            ]
        );
        GarageForecastingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Forecasting crew 2 · Chika Osei Pioneerbarn · Pioneerbarn'],
            [
                'station_name' => 'Garage Forecasting crew 2 · Chika Osei Pioneerbarn · Pioneerbarn',
                'overtime_ok' => false,
                'crew_note' => 'Garage Forecasting crew 2 · Chika Osei Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 327.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Chika Osei Pioneerbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 327.00
            ]
        );
        GarageForecastingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Forecasting crew 3 · Kwame Boateng Pioneerbarn · Pioneerbarn'],
            [
                'station_name' => 'Garage Forecasting crew 3 · Kwame Boateng Pioneerbarn · Pioneerbarn',
                'overtime_ok' => true,
                'crew_note' => 'Garage Forecasting crew 3 · Kwame Boateng Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 351.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Kwame Boateng Pioneerbarn',
                'shift_name' => 'close',
                'hourly_rate' => 351.00
            ]
        );
        GarageForecastingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Forecasting crew 4 · Amina Osei Pioneerbarn · Pioneerbarn'],
            [
                'station_name' => 'Garage Forecasting crew 4 · Amina Osei Pioneerbarn · Pioneerbarn',
                'overtime_ok' => false,
                'crew_note' => 'Garage Forecasting crew 4 · Amina Osei Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 375.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amina Osei Pioneerbarn',
                'shift_name' => 'night',
                'hourly_rate' => 375.00
            ]
        );
        GarageForecastingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Forecasting supply 1 · Jelani Boateng Pioneerbarn · Pioneerbarn'],
            [
                'sku_code' => 'Garage Forecasting supply 1 · Jelani Boateng Pioneerbarn · Pioneerbarn',
                'last_cost' => 314.00,
                'lead_days' => 52,
                'min_order' => 52,
                'contract_until' => '2026-12-15',
                'currency_code' => 'Addis Ababa Currency 1'
            ]
        );
        GarageForecastingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Forecasting supply 2 · Zuri Osei Pioneerbarn · Pioneerbarn'],
            [
                'sku_code' => 'Garage Forecasting supply 2 · Zuri Osei Pioneerbarn · Pioneerbarn',
                'last_cost' => 338.00,
                'lead_days' => 57,
                'min_order' => 57,
                'contract_until' => '2026-12-16',
                'currency_code' => 'Addis Ababa Currency 2'
            ]
        );
        GarageForecastingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Forecasting supply 3 · Kofi Boateng Pioneerbarn · Pioneerbarn'],
            [
                'sku_code' => 'Garage Forecasting supply 3 · Kofi Boateng Pioneerbarn · Pioneerbarn',
                'last_cost' => 362.00,
                'lead_days' => 62,
                'min_order' => 62,
                'contract_until' => '2026-12-17',
                'currency_code' => 'Addis Ababa Currency 3'
            ]
        );
        GarageForecastingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Forecasting supply 4 · Ayo Osei Pioneerbarn · Pioneerbarn'],
            [
                'sku_code' => 'Garage Forecasting supply 4 · Ayo Osei Pioneerbarn · Pioneerbarn',
                'last_cost' => 386.00,
                'lead_days' => 67,
                'min_order' => 67,
                'contract_until' => '2026-12-18',
                'currency_code' => 'Addis Ababa Currency 4'
            ]
        );
        GarageForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Forecasting diary 1 · Imani Boateng Pioneerbarn · Pioneerbarn'],
            [
                'location_name' => 'Garage Forecasting diary 1 · Imani Boateng Pioneerbarn · Pioneerbarn',
                'entry_body' => 'Garage Forecasting diary 1 · Imani Boateng Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 325.00 ETB. It belongs on the Diary · Pioneerbarn book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 325.00,
                'next_step' => 'Addis Ababa Next step 1',
                'happened_at' => '2026-12-15 08:15:00'
            ]
        );
        GarageForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Forecasting diary 2 · Thabo Osei Pioneerbarn · Pioneerbarn'],
            [
                'location_name' => 'Garage Forecasting diary 2 · Thabo Osei Pioneerbarn · Pioneerbarn',
                'entry_body' => 'Garage Forecasting diary 2 · Thabo Osei Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 349.00 ETB. It belongs on the Diary · Pioneerbarn book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 349.00,
                'next_step' => 'Addis Ababa Next step 2',
                'happened_at' => '2026-12-16 09:15:00'
            ]
        );
        GarageForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Forecasting diary 3 · Nia Boateng Pioneerbarn · Pioneerbarn'],
            [
                'location_name' => 'Garage Forecasting diary 3 · Nia Boateng Pioneerbarn · Pioneerbarn',
                'entry_body' => 'Garage Forecasting diary 3 · Nia Boateng Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 373.00 ETB. It belongs on the Diary · Pioneerbarn book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 373.00,
                'next_step' => 'Addis Ababa Next step 3',
                'happened_at' => '2026-12-17 10:15:00'
            ]
        );
        GarageForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Forecasting diary 4 · Sefu Osei Pioneerbarn · Pioneerbarn'],
            [
                'location_name' => 'Garage Forecasting diary 4 · Sefu Osei Pioneerbarn · Pioneerbarn',
                'entry_body' => 'Garage Forecasting diary 4 · Sefu Osei Pioneerbarn · Pioneerbarn is a automotive row for Pioneerbarn in Addis Ababa, Ethiopia. The amount on this row is 397.00 ETB. It belongs on the Diary · Pioneerbarn book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 397.00,
                'next_step' => 'Addis Ababa Next step 4',
                'happened_at' => '2026-12-18 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-forecasting-open'],
            [
                'title' => 'How Pioneerbarn opens Garage Forecasting',
                'excerpt' => 'In Addis Ababa, Pioneerbarn runs Garage Forecasting as the daily book of the garage, from the first quote to the paid invoice.',
                'body' => 'Pioneerbarn in Addis Ababa runs Garage Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-forecasting-monday'],
            [
                'title' => 'Garage Forecasting Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Forecasting, then Money · Pioneerbarn, then Diary · Pioneerbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
