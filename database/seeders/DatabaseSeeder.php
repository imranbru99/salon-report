<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonReportRecord;
use App\Models\SalonReportParty;
use App\Models\SalonReportCash;
use App\Models\SalonReportCrew;
use App\Models\SalonReportSupply;
use App\Models\SalonReportDiary;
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
                'name' => 'Sablefield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000695',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-report.test'],
            [
                'name' => 'Amina Akter Sablefield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000006951',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-report.test'],
            [
                'name' => 'Yusuf Ali Sablefield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000006952',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sablefield',
            'legal_name' => 'Sablefield Salon Report',
            'tagline' => 'Salon Report in Colombo',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '795 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000695',
            'company_email' => 'hello@salon-report.test',
            'whatsapp' => '9400000695',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'SABL-0695',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonReportRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Report record 1 · Amina Akter Sablefield · Sablefield'],
            [
                'service_name' => 'Salon Report record 1 · Amina Akter Sablefield · Sablefield',
                'stylist_name' => 'Amina Akter Sablefield',
                'retail_added' => true,
                'owner_name' => 'Amina Akter Sablefield',
                'location_name' => 'Amina Akter Sablefield',
                'quantity_count' => 67
            ]
        );
        SalonReportRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Report record 2 · Yusuf Ali Sablefield · Sablefield'],
            [
                'service_name' => 'Salon Report record 2 · Yusuf Ali Sablefield · Sablefield',
                'stylist_name' => 'Yusuf Ali Sablefield',
                'retail_added' => false,
                'owner_name' => 'Yusuf Ali Sablefield',
                'location_name' => 'Yusuf Ali Sablefield',
                'quantity_count' => 72
            ]
        );
        SalonReportRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Report record 3 · Noor Akter Sablefield · Sablefield'],
            [
                'service_name' => 'Salon Report record 3 · Noor Akter Sablefield · Sablefield',
                'stylist_name' => 'Noor Akter Sablefield',
                'retail_added' => true,
                'owner_name' => 'Noor Akter Sablefield',
                'location_name' => 'Noor Akter Sablefield',
                'quantity_count' => 77
            ]
        );
        SalonReportRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Report record 4 · Farid Ali Sablefield · Sablefield'],
            [
                'service_name' => 'Salon Report record 4 · Farid Ali Sablefield · Sablefield',
                'stylist_name' => 'Farid Ali Sablefield',
                'retail_added' => false,
                'owner_name' => 'Farid Ali Sablefield',
                'location_name' => 'Farid Ali Sablefield',
                'quantity_count' => 82
            ]
        );
        SalonReportParty::query()->updateOrCreate(
            ['account_name' => 'Salon Report party 1 · Hana Akter Sablefield · Sablefield'],
            [
                'account_name' => 'Salon Report party 1 · Hana Akter Sablefield · Sablefield',
                'contact_name' => 'Hana Akter Sablefield',
                'opened_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'location_name' => 'Hana Akter Sablefield',
                'renewal_on' => '2026-12-21'
            ]
        );
        SalonReportParty::query()->updateOrCreate(
            ['account_name' => 'Salon Report party 2 · Imran Ali Sablefield · Sablefield'],
            [
                'account_name' => 'Salon Report party 2 · Imran Ali Sablefield · Sablefield',
                'contact_name' => 'Imran Ali Sablefield',
                'opened_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'location_name' => 'Imran Ali Sablefield',
                'renewal_on' => '2026-12-22'
            ]
        );
        SalonReportParty::query()->updateOrCreate(
            ['account_name' => 'Salon Report party 3 · Sadia Akter Sablefield · Sablefield'],
            [
                'account_name' => 'Salon Report party 3 · Sadia Akter Sablefield · Sablefield',
                'contact_name' => 'Sadia Akter Sablefield',
                'opened_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'location_name' => 'Sadia Akter Sablefield',
                'renewal_on' => '2026-12-23'
            ]
        );
        SalonReportParty::query()->updateOrCreate(
            ['account_name' => 'Salon Report party 4 · Rahim Ali Sablefield · Sablefield'],
            [
                'account_name' => 'Salon Report party 4 · Rahim Ali Sablefield · Sablefield',
                'contact_name' => 'Rahim Ali Sablefield',
                'opened_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'location_name' => 'Rahim Ali Sablefield',
                'renewal_on' => '2026-12-24'
            ]
        );
        SalonReportCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Report cash 1 · Lamia Akter Sablefield · Sablefield'],
            [
                'payer_name' => 'Salon Report cash 1 · Lamia Akter Sablefield · Sablefield',
                'due_on' => '2026-12-21',
                'paid_amount' => 3667.00,
                'reference_code' => 'Colombo Reference 1',
                'chase_on' => '2026-12-21',
                'receipt_sent' => true
            ]
        );
        SalonReportCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Report cash 2 · Kabir Ali Sablefield · Sablefield'],
            [
                'payer_name' => 'Salon Report cash 2 · Kabir Ali Sablefield · Sablefield',
                'due_on' => '2026-12-22',
                'paid_amount' => 3691.00,
                'reference_code' => 'Colombo Reference 2',
                'chase_on' => '2026-12-22',
                'receipt_sent' => false
            ]
        );
        SalonReportCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Report cash 3 · Nusrat Akter Sablefield · Sablefield'],
            [
                'payer_name' => 'Salon Report cash 3 · Nusrat Akter Sablefield · Sablefield',
                'due_on' => '2026-12-23',
                'paid_amount' => 3715.00,
                'reference_code' => 'Colombo Reference 3',
                'chase_on' => '2026-12-23',
                'receipt_sent' => true
            ]
        );
        SalonReportCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Report cash 4 · Tariq Ali Sablefield · Sablefield'],
            [
                'payer_name' => 'Salon Report cash 4 · Tariq Ali Sablefield · Sablefield',
                'due_on' => '2026-12-24',
                'paid_amount' => 3739.00,
                'reference_code' => 'Colombo Reference 4',
                'chase_on' => '2026-12-24',
                'receipt_sent' => false
            ]
        );
        SalonReportCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Report crew 1 · Amina Akter Sablefield · Sablefield'],
            [
                'role_title' => 'Salon Report crew 1 · Amina Akter Sablefield · Sablefield',
                'hourly_rate' => 3678.00,
                'skill_name' => 'Amina Akter Sablefield',
                'review_on' => '2026-12-21',
                'badge_code' => 'Colombo Badge 1',
                'emergency_name' => 'Amina Akter Sablefield'
            ]
        );
        SalonReportCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Report crew 2 · Yusuf Ali Sablefield · Sablefield'],
            [
                'role_title' => 'Salon Report crew 2 · Yusuf Ali Sablefield · Sablefield',
                'hourly_rate' => 3702.00,
                'skill_name' => 'Yusuf Ali Sablefield',
                'review_on' => '2026-12-22',
                'badge_code' => 'Colombo Badge 2',
                'emergency_name' => 'Yusuf Ali Sablefield'
            ]
        );
        SalonReportCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Report crew 3 · Noor Akter Sablefield · Sablefield'],
            [
                'role_title' => 'Salon Report crew 3 · Noor Akter Sablefield · Sablefield',
                'hourly_rate' => 3726.00,
                'skill_name' => 'Noor Akter Sablefield',
                'review_on' => '2026-12-23',
                'badge_code' => 'Colombo Badge 3',
                'emergency_name' => 'Noor Akter Sablefield'
            ]
        );
        SalonReportCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Report crew 4 · Farid Ali Sablefield · Sablefield'],
            [
                'role_title' => 'Salon Report crew 4 · Farid Ali Sablefield · Sablefield',
                'hourly_rate' => 3750.00,
                'skill_name' => 'Farid Ali Sablefield',
                'review_on' => '2026-12-24',
                'badge_code' => 'Colombo Badge 4',
                'emergency_name' => 'Farid Ali Sablefield'
            ]
        );
        SalonReportSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Report supply 1 · Hana Akter Sablefield · Sablefield'],
            [
                'item_name' => 'Salon Report supply 1 · Hana Akter Sablefield · Sablefield',
                'last_cost' => 3689.00,
                'lead_days' => 67,
                'contract_until' => '2026-12-21',
                'quality_ok' => true,
                'supply_note' => 'Salon Report supply 1 · Hana Akter Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3689.00 LKR. It belongs on the Suppliers · Salon Report book and is not reused by another application.'
            ]
        );
        SalonReportSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Report supply 2 · Imran Ali Sablefield · Sablefield'],
            [
                'item_name' => 'Salon Report supply 2 · Imran Ali Sablefield · Sablefield',
                'last_cost' => 3713.00,
                'lead_days' => 72,
                'contract_until' => '2026-12-22',
                'quality_ok' => false,
                'supply_note' => 'Salon Report supply 2 · Imran Ali Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3713.00 LKR. It belongs on the Suppliers · Salon Report book and is not reused by another application.'
            ]
        );
        SalonReportSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Report supply 3 · Sadia Akter Sablefield · Sablefield'],
            [
                'item_name' => 'Salon Report supply 3 · Sadia Akter Sablefield · Sablefield',
                'last_cost' => 3737.00,
                'lead_days' => 77,
                'contract_until' => '2026-12-23',
                'quality_ok' => true,
                'supply_note' => 'Salon Report supply 3 · Sadia Akter Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3737.00 LKR. It belongs on the Suppliers · Salon Report book and is not reused by another application.'
            ]
        );
        SalonReportSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Report supply 4 · Rahim Ali Sablefield · Sablefield'],
            [
                'item_name' => 'Salon Report supply 4 · Rahim Ali Sablefield · Sablefield',
                'last_cost' => 3761.00,
                'lead_days' => 82,
                'contract_until' => '2026-12-24',
                'quality_ok' => false,
                'supply_note' => 'Salon Report supply 4 · Rahim Ali Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3761.00 LKR. It belongs on the Suppliers · Salon Report book and is not reused by another application.'
            ]
        );
        SalonReportDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Report diary 1 · Lamia Akter Sablefield · Sablefield'],
            [
                'location_name' => 'Salon Report diary 1 · Lamia Akter Sablefield · Sablefield',
                'entry_body' => 'Salon Report diary 1 · Lamia Akter Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3700.00 LKR. It belongs on the Diary · Sablefield book and is not reused by another application.',
                'witness_name' => 'Lamia Akter Sablefield',
                'minutes_spent' => 67,
                'next_step' => 'Colombo Next step 1',
                'happened_on' => '2026-12-21'
            ]
        );
        SalonReportDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Report diary 2 · Kabir Ali Sablefield · Sablefield'],
            [
                'location_name' => 'Salon Report diary 2 · Kabir Ali Sablefield · Sablefield',
                'entry_body' => 'Salon Report diary 2 · Kabir Ali Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3724.00 LKR. It belongs on the Diary · Sablefield book and is not reused by another application.',
                'witness_name' => 'Kabir Ali Sablefield',
                'minutes_spent' => 72,
                'next_step' => 'Colombo Next step 2',
                'happened_on' => '2026-12-22'
            ]
        );
        SalonReportDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Report diary 3 · Nusrat Akter Sablefield · Sablefield'],
            [
                'location_name' => 'Salon Report diary 3 · Nusrat Akter Sablefield · Sablefield',
                'entry_body' => 'Salon Report diary 3 · Nusrat Akter Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3748.00 LKR. It belongs on the Diary · Sablefield book and is not reused by another application.',
                'witness_name' => 'Nusrat Akter Sablefield',
                'minutes_spent' => 77,
                'next_step' => 'Colombo Next step 3',
                'happened_on' => '2026-12-23'
            ]
        );
        SalonReportDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Report diary 4 · Tariq Ali Sablefield · Sablefield'],
            [
                'location_name' => 'Salon Report diary 4 · Tariq Ali Sablefield · Sablefield',
                'entry_body' => 'Salon Report diary 4 · Tariq Ali Sablefield · Sablefield is a salon and wellness row for Sablefield in Colombo, Sri Lanka. The amount on this row is 3772.00 LKR. It belongs on the Diary · Sablefield book and is not reused by another application.',
                'witness_name' => 'Tariq Ali Sablefield',
                'minutes_spent' => 82,
                'next_step' => 'Colombo Next step 4',
                'happened_on' => '2026-12-24'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-report-open'],
            [
                'title' => 'How Sablefield opens Salon Report',
                'excerpt' => 'Sablefield\'s Salon Report is the salon and wellness record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Sablefield in Colombo runs Salon Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-report-monday'],
            [
                'title' => 'Salon Report Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Report, then Money · Sablefield, then Diary · Sablefield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
