<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonTrainingRecord;
use App\Models\SalonTrainingParty;
use App\Models\SalonTrainingCash;
use App\Models\SalonTrainingCrew;
use App\Models\SalonTrainingSupply;
use App\Models\SalonTrainingDiary;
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
                'name' => 'Clearloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000724',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-training.test'],
            [
                'name' => 'Amara Abebe Clearloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000007241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-training.test'],
            [
                'name' => 'Chika Adebayo Clearloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000007242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearloft',
            'legal_name' => 'Clearloft Salon Training',
            'tagline' => 'Salon Training in Addis Ababa',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '824 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000724',
            'company_email' => 'hello@salon-training.test',
            'whatsapp' => '25100000724',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'CLEA-0724',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonTrainingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Training record 1 · Amara Abebe Clearloft · Clearloft'],
            [
                'service_name' => 'Salon Training record 1 · Amara Abebe Clearloft · Clearloft',
                'stylist_name' => 'Amara Abebe Clearloft',
                'retail_added' => true,
                'channel_name' => 'Amara Abebe Clearloft',
                'handler_name' => 'Amara Abebe Clearloft',
                'external_ref' => 'Addis Ababa External reference 1'
            ]
        );
        SalonTrainingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Training record 2 · Chika Adebayo Clearloft · Clearloft'],
            [
                'service_name' => 'Salon Training record 2 · Chika Adebayo Clearloft · Clearloft',
                'stylist_name' => 'Chika Adebayo Clearloft',
                'retail_added' => false,
                'channel_name' => 'Chika Adebayo Clearloft',
                'handler_name' => 'Chika Adebayo Clearloft',
                'external_ref' => 'Addis Ababa External reference 2'
            ]
        );
        SalonTrainingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Training record 3 · Kwame Abebe Clearloft · Clearloft'],
            [
                'service_name' => 'Salon Training record 3 · Kwame Abebe Clearloft · Clearloft',
                'stylist_name' => 'Kwame Abebe Clearloft',
                'retail_added' => true,
                'channel_name' => 'Kwame Abebe Clearloft',
                'handler_name' => 'Kwame Abebe Clearloft',
                'external_ref' => 'Addis Ababa External reference 3'
            ]
        );
        SalonTrainingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Training record 4 · Amina Adebayo Clearloft · Clearloft'],
            [
                'service_name' => 'Salon Training record 4 · Amina Adebayo Clearloft · Clearloft',
                'stylist_name' => 'Amina Adebayo Clearloft',
                'retail_added' => false,
                'channel_name' => 'Amina Adebayo Clearloft',
                'handler_name' => 'Amina Adebayo Clearloft',
                'external_ref' => 'Addis Ababa External reference 4'
            ]
        );
        SalonTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Training party 1 · Jelani Abebe Clearloft · Clearloft'],
            [
                'account_name' => 'Salon Training party 1 · Jelani Abebe Clearloft · Clearloft',
                'contact_name' => 'Jelani Abebe Clearloft',
                'opened_on' => '2026-12-23',
                'handler_name' => 'Jelani Abebe Clearloft',
                'tax_amount' => 4207.00,
                'balance_due' => 4207.00
            ]
        );
        SalonTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Training party 2 · Zuri Adebayo Clearloft · Clearloft'],
            [
                'account_name' => 'Salon Training party 2 · Zuri Adebayo Clearloft · Clearloft',
                'contact_name' => 'Zuri Adebayo Clearloft',
                'opened_on' => '2026-12-24',
                'handler_name' => 'Zuri Adebayo Clearloft',
                'tax_amount' => 4231.00,
                'balance_due' => 4231.00
            ]
        );
        SalonTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Training party 3 · Kofi Abebe Clearloft · Clearloft'],
            [
                'account_name' => 'Salon Training party 3 · Kofi Abebe Clearloft · Clearloft',
                'contact_name' => 'Kofi Abebe Clearloft',
                'opened_on' => '2026-12-25',
                'handler_name' => 'Kofi Abebe Clearloft',
                'tax_amount' => 4255.00,
                'balance_due' => 4255.00
            ]
        );
        SalonTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Training party 4 · Ayo Adebayo Clearloft · Clearloft'],
            [
                'account_name' => 'Salon Training party 4 · Ayo Adebayo Clearloft · Clearloft',
                'contact_name' => 'Ayo Adebayo Clearloft',
                'opened_on' => '2026-12-26',
                'handler_name' => 'Ayo Adebayo Clearloft',
                'tax_amount' => 4279.00,
                'balance_due' => 4279.00
            ]
        );
        SalonTrainingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Training cash 1 · Imani Abebe Clearloft · Clearloft'],
            [
                'payer_name' => 'Salon Training cash 1 · Imani Abebe Clearloft · Clearloft',
                'tax_amount' => 4218.00,
                'paid_amount' => 4218.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        SalonTrainingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Training cash 2 · Thabo Adebayo Clearloft · Clearloft'],
            [
                'payer_name' => 'Salon Training cash 2 · Thabo Adebayo Clearloft · Clearloft',
                'tax_amount' => 4242.00,
                'paid_amount' => 4242.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        SalonTrainingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Training cash 3 · Nia Abebe Clearloft · Clearloft'],
            [
                'payer_name' => 'Salon Training cash 3 · Nia Abebe Clearloft · Clearloft',
                'tax_amount' => 4266.00,
                'paid_amount' => 4266.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        SalonTrainingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Training cash 4 · Sefu Adebayo Clearloft · Clearloft'],
            [
                'payer_name' => 'Salon Training cash 4 · Sefu Adebayo Clearloft · Clearloft',
                'tax_amount' => 4290.00,
                'paid_amount' => 4290.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        SalonTrainingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Training crew 1 · Amara Abebe Clearloft · Clearloft'],
            [
                'role_title' => 'Salon Training crew 1 · Amara Abebe Clearloft · Clearloft',
                'hired_on' => '2026-12-23',
                'active_crew' => true,
                'overtime_ok' => true,
                'crew_note' => 'Salon Training crew 1 · Amara Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4229.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amara Abebe Clearloft'
            ]
        );
        SalonTrainingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Training crew 2 · Chika Adebayo Clearloft · Clearloft'],
            [
                'role_title' => 'Salon Training crew 2 · Chika Adebayo Clearloft · Clearloft',
                'hired_on' => '2026-12-24',
                'active_crew' => false,
                'overtime_ok' => false,
                'crew_note' => 'Salon Training crew 2 · Chika Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4253.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Chika Adebayo Clearloft'
            ]
        );
        SalonTrainingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Training crew 3 · Kwame Abebe Clearloft · Clearloft'],
            [
                'role_title' => 'Salon Training crew 3 · Kwame Abebe Clearloft · Clearloft',
                'hired_on' => '2026-12-25',
                'active_crew' => true,
                'overtime_ok' => true,
                'crew_note' => 'Salon Training crew 3 · Kwame Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4277.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Kwame Abebe Clearloft'
            ]
        );
        SalonTrainingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Training crew 4 · Amina Adebayo Clearloft · Clearloft'],
            [
                'role_title' => 'Salon Training crew 4 · Amina Adebayo Clearloft · Clearloft',
                'hired_on' => '2026-12-26',
                'active_crew' => false,
                'overtime_ok' => false,
                'crew_note' => 'Salon Training crew 4 · Amina Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4301.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amina Adebayo Clearloft'
            ]
        );
        SalonTrainingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Training supply 1 · Jelani Abebe Clearloft · Clearloft'],
            [
                'item_name' => 'Salon Training supply 1 · Jelani Abebe Clearloft · Clearloft',
                'next_delivery' => '2026-12-23',
                'preferred' => true,
                'warehouse_name' => 'Jelani Abebe Clearloft',
                'tax_number' => 'Addis Ababa Tax number 1',
                'currency_code' => 'Addis Ababa Currency 1'
            ]
        );
        SalonTrainingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Training supply 2 · Zuri Adebayo Clearloft · Clearloft'],
            [
                'item_name' => 'Salon Training supply 2 · Zuri Adebayo Clearloft · Clearloft',
                'next_delivery' => '2026-12-24',
                'preferred' => false,
                'warehouse_name' => 'Zuri Adebayo Clearloft',
                'tax_number' => 'Addis Ababa Tax number 2',
                'currency_code' => 'Addis Ababa Currency 2'
            ]
        );
        SalonTrainingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Training supply 3 · Kofi Abebe Clearloft · Clearloft'],
            [
                'item_name' => 'Salon Training supply 3 · Kofi Abebe Clearloft · Clearloft',
                'next_delivery' => '2026-12-25',
                'preferred' => true,
                'warehouse_name' => 'Kofi Abebe Clearloft',
                'tax_number' => 'Addis Ababa Tax number 3',
                'currency_code' => 'Addis Ababa Currency 3'
            ]
        );
        SalonTrainingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Training supply 4 · Ayo Adebayo Clearloft · Clearloft'],
            [
                'item_name' => 'Salon Training supply 4 · Ayo Adebayo Clearloft · Clearloft',
                'next_delivery' => '2026-12-26',
                'preferred' => false,
                'warehouse_name' => 'Ayo Adebayo Clearloft',
                'tax_number' => 'Addis Ababa Tax number 4',
                'currency_code' => 'Addis Ababa Currency 4'
            ]
        );
        SalonTrainingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Training diary 1 · Imani Abebe Clearloft · Clearloft'],
            [
                'attachment_ref' => 'Salon Training diary 1 · Imani Abebe Clearloft · Clearloft',
                'minutes_spent' => 6,
                'public_flag' => true,
                'diary_note' => 'Salon Training diary 1 · Imani Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4251.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.',
                'happened_on' => '2026-12-23',
                'entry_body' => 'Salon Training diary 1 · Imani Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4251.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.'
            ]
        );
        SalonTrainingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Training diary 2 · Thabo Adebayo Clearloft · Clearloft'],
            [
                'attachment_ref' => 'Salon Training diary 2 · Thabo Adebayo Clearloft · Clearloft',
                'minutes_spent' => 11,
                'public_flag' => false,
                'diary_note' => 'Salon Training diary 2 · Thabo Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4275.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.',
                'happened_on' => '2026-12-24',
                'entry_body' => 'Salon Training diary 2 · Thabo Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4275.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.'
            ]
        );
        SalonTrainingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Training diary 3 · Nia Abebe Clearloft · Clearloft'],
            [
                'attachment_ref' => 'Salon Training diary 3 · Nia Abebe Clearloft · Clearloft',
                'minutes_spent' => 16,
                'public_flag' => true,
                'diary_note' => 'Salon Training diary 3 · Nia Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4299.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.',
                'happened_on' => '2026-12-25',
                'entry_body' => 'Salon Training diary 3 · Nia Abebe Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4299.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.'
            ]
        );
        SalonTrainingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Training diary 4 · Sefu Adebayo Clearloft · Clearloft'],
            [
                'attachment_ref' => 'Salon Training diary 4 · Sefu Adebayo Clearloft · Clearloft',
                'minutes_spent' => 21,
                'public_flag' => false,
                'diary_note' => 'Salon Training diary 4 · Sefu Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4323.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.',
                'happened_on' => '2026-12-26',
                'entry_body' => 'Salon Training diary 4 · Sefu Adebayo Clearloft · Clearloft is a salon and wellness row for Clearloft in Addis Ababa, Ethiopia. The amount on this row is 4323.00 ETB. It belongs on the Diary · Clearloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-training-open'],
            [
                'title' => 'How Clearloft opens Salon Training',
                'excerpt' => 'Salon Training at Clearloft is how a Addis Ababa salon opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Clearloft in Addis Ababa runs Salon Training from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-training-monday'],
            [
                'title' => 'Salon Training Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Training, then Money · Clearloft, then Diary · Clearloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
