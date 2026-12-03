<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalConstructionRecord;
use App\Models\ClientPortalConstructionParty;
use App\Models\ClientPortalConstructionCash;
use App\Models\ClientPortalConstructionCrew;
use App\Models\ClientPortalConstructionSupply;
use App\Models\ClientPortalConstructionDiary;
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
                'name' => 'Driftyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000280',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-construction.test'],
            [
                'name' => 'Amina Ali Driftyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000002801',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-construction.test'],
            [
                'name' => 'Yusuf Akter Driftyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000002802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftyard',
            'legal_name' => 'Driftyard Client Portal Construction',
            'tagline' => 'Client Portal Construction in Kathmandu',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '380 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000280',
            'company_email' => 'hello@client-portal-construction.test',
            'whatsapp' => '97700000280',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'DRIF-0280',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Client Portal Construction record 1 · Amina Ali Driftyard · Driftyard'],
            [
                'job_code' => 'Client Portal Construction record 1 · Amina Ali Driftyard · Driftyard',
                'site_name' => 'Amina Ali Driftyard',
                'cost_to_date' => 560.00,
                'safe_to_work' => true,
                'tax_amount' => 560.00,
                'sequence_no' => 12
            ]
        );
        ClientPortalConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Client Portal Construction record 2 · Yusuf Akter Driftyard · Driftyard'],
            [
                'job_code' => 'Client Portal Construction record 2 · Yusuf Akter Driftyard · Driftyard',
                'site_name' => 'Yusuf Akter Driftyard',
                'cost_to_date' => 584.00,
                'safe_to_work' => false,
                'tax_amount' => 584.00,
                'sequence_no' => 17
            ]
        );
        ClientPortalConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Client Portal Construction record 3 · Noor Ali Driftyard · Driftyard'],
            [
                'job_code' => 'Client Portal Construction record 3 · Noor Ali Driftyard · Driftyard',
                'site_name' => 'Noor Ali Driftyard',
                'cost_to_date' => 608.00,
                'safe_to_work' => true,
                'tax_amount' => 608.00,
                'sequence_no' => 22
            ]
        );
        ClientPortalConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Client Portal Construction record 4 · Farid Akter Driftyard · Driftyard'],
            [
                'job_code' => 'Client Portal Construction record 4 · Farid Akter Driftyard · Driftyard',
                'site_name' => 'Farid Akter Driftyard',
                'cost_to_date' => 632.00,
                'safe_to_work' => false,
                'tax_amount' => 632.00,
                'sequence_no' => 27
            ]
        );
        ClientPortalConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Construction party 1 · Hana Ali Driftyard · Driftyard'],
            [
                'account_name' => 'Client Portal Construction party 1 · Hana Ali Driftyard · Driftyard',
                'contact_name' => 'Hana Ali Driftyard',
                'open_balance' => 571.00,
                'account_note' => 'Client Portal Construction party 1 · Hana Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 571.00 NPR. It belongs on the Accounts · Client Portal Construction book and is not reused by another application.',
                'location_name' => 'Hana Ali Driftyard',
                'renewal_on' => '2026-12-11'
            ]
        );
        ClientPortalConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Construction party 2 · Imran Akter Driftyard · Driftyard'],
            [
                'account_name' => 'Client Portal Construction party 2 · Imran Akter Driftyard · Driftyard',
                'contact_name' => 'Imran Akter Driftyard',
                'open_balance' => 595.00,
                'account_note' => 'Client Portal Construction party 2 · Imran Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 595.00 NPR. It belongs on the Accounts · Client Portal Construction book and is not reused by another application.',
                'location_name' => 'Imran Akter Driftyard',
                'renewal_on' => '2026-12-12'
            ]
        );
        ClientPortalConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Construction party 3 · Sadia Ali Driftyard · Driftyard'],
            [
                'account_name' => 'Client Portal Construction party 3 · Sadia Ali Driftyard · Driftyard',
                'contact_name' => 'Sadia Ali Driftyard',
                'open_balance' => 619.00,
                'account_note' => 'Client Portal Construction party 3 · Sadia Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 619.00 NPR. It belongs on the Accounts · Client Portal Construction book and is not reused by another application.',
                'location_name' => 'Sadia Ali Driftyard',
                'renewal_on' => '2026-12-13'
            ]
        );
        ClientPortalConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Construction party 4 · Rahim Akter Driftyard · Driftyard'],
            [
                'account_name' => 'Client Portal Construction party 4 · Rahim Akter Driftyard · Driftyard',
                'contact_name' => 'Rahim Akter Driftyard',
                'open_balance' => 643.00,
                'account_note' => 'Client Portal Construction party 4 · Rahim Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 643.00 NPR. It belongs on the Accounts · Client Portal Construction book and is not reused by another application.',
                'location_name' => 'Rahim Akter Driftyard',
                'renewal_on' => '2026-12-14'
            ]
        );
        ClientPortalConstructionCash::query()->updateOrCreate(
            ['reference_code' => 'Client Portal Construction cash 1 · Lamia Ali Driftyard · Driftyard'],
            [
                'reference_code' => 'Client Portal Construction cash 1 · Lamia Ali Driftyard · Driftyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'net_amount' => 582.00,
                'tax_amount' => 582.00
            ]
        );
        ClientPortalConstructionCash::query()->updateOrCreate(
            ['reference_code' => 'Client Portal Construction cash 2 · Kabir Akter Driftyard · Driftyard'],
            [
                'reference_code' => 'Client Portal Construction cash 2 · Kabir Akter Driftyard · Driftyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'net_amount' => 606.00,
                'tax_amount' => 606.00
            ]
        );
        ClientPortalConstructionCash::query()->updateOrCreate(
            ['reference_code' => 'Client Portal Construction cash 3 · Nusrat Ali Driftyard · Driftyard'],
            [
                'reference_code' => 'Client Portal Construction cash 3 · Nusrat Ali Driftyard · Driftyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'net_amount' => 630.00,
                'tax_amount' => 630.00
            ]
        );
        ClientPortalConstructionCash::query()->updateOrCreate(
            ['reference_code' => 'Client Portal Construction cash 4 · Tariq Akter Driftyard · Driftyard'],
            [
                'reference_code' => 'Client Portal Construction cash 4 · Tariq Akter Driftyard · Driftyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'net_amount' => 654.00,
                'tax_amount' => 654.00
            ]
        );
        ClientPortalConstructionCrew::query()->updateOrCreate(
            ['phone_no' => 'Client Portal Construction crew 1 · Amina Ali Driftyard · Driftyard'],
            [
                'phone_no' => 'Client Portal Construction crew 1 · Amina Ali Driftyard · Driftyard',
                'skill_name' => 'Amina Ali Driftyard',
                'review_on' => '2026-12-11',
                'badge_code' => 'Kathmandu Badge 1',
                'shift_name' => 'open',
                'hourly_rate' => 593.00
            ]
        );
        ClientPortalConstructionCrew::query()->updateOrCreate(
            ['phone_no' => 'Client Portal Construction crew 2 · Yusuf Akter Driftyard · Driftyard'],
            [
                'phone_no' => 'Client Portal Construction crew 2 · Yusuf Akter Driftyard · Driftyard',
                'skill_name' => 'Yusuf Akter Driftyard',
                'review_on' => '2026-12-12',
                'badge_code' => 'Kathmandu Badge 2',
                'shift_name' => 'mid',
                'hourly_rate' => 617.00
            ]
        );
        ClientPortalConstructionCrew::query()->updateOrCreate(
            ['phone_no' => 'Client Portal Construction crew 3 · Noor Ali Driftyard · Driftyard'],
            [
                'phone_no' => 'Client Portal Construction crew 3 · Noor Ali Driftyard · Driftyard',
                'skill_name' => 'Noor Ali Driftyard',
                'review_on' => '2026-12-13',
                'badge_code' => 'Kathmandu Badge 3',
                'shift_name' => 'close',
                'hourly_rate' => 641.00
            ]
        );
        ClientPortalConstructionCrew::query()->updateOrCreate(
            ['phone_no' => 'Client Portal Construction crew 4 · Farid Akter Driftyard · Driftyard'],
            [
                'phone_no' => 'Client Portal Construction crew 4 · Farid Akter Driftyard · Driftyard',
                'skill_name' => 'Farid Akter Driftyard',
                'review_on' => '2026-12-14',
                'badge_code' => 'Kathmandu Badge 4',
                'shift_name' => 'night',
                'hourly_rate' => 665.00
            ]
        );
        ClientPortalConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Client Portal Construction supply 1 · Hana Ali Driftyard · Driftyard'],
            [
                'sku_code' => 'Client Portal Construction supply 1 · Hana Ali Driftyard · Driftyard',
                'pack_qty' => 12,
                'lead_days' => 12,
                'min_order' => 12,
                'supply_note' => 'Client Portal Construction supply 1 · Hana Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 604.00 NPR. It belongs on the Suppliers · Client Portal Construction book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 1'
            ]
        );
        ClientPortalConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Client Portal Construction supply 2 · Imran Akter Driftyard · Driftyard'],
            [
                'sku_code' => 'Client Portal Construction supply 2 · Imran Akter Driftyard · Driftyard',
                'pack_qty' => 17,
                'lead_days' => 17,
                'min_order' => 17,
                'supply_note' => 'Client Portal Construction supply 2 · Imran Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 628.00 NPR. It belongs on the Suppliers · Client Portal Construction book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 2'
            ]
        );
        ClientPortalConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Client Portal Construction supply 3 · Sadia Ali Driftyard · Driftyard'],
            [
                'sku_code' => 'Client Portal Construction supply 3 · Sadia Ali Driftyard · Driftyard',
                'pack_qty' => 22,
                'lead_days' => 22,
                'min_order' => 22,
                'supply_note' => 'Client Portal Construction supply 3 · Sadia Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 652.00 NPR. It belongs on the Suppliers · Client Portal Construction book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 3'
            ]
        );
        ClientPortalConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Client Portal Construction supply 4 · Rahim Akter Driftyard · Driftyard'],
            [
                'sku_code' => 'Client Portal Construction supply 4 · Rahim Akter Driftyard · Driftyard',
                'pack_qty' => 27,
                'lead_days' => 27,
                'min_order' => 27,
                'supply_note' => 'Client Portal Construction supply 4 · Rahim Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 676.00 NPR. It belongs on the Suppliers · Client Portal Construction book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 4'
            ]
        );
        ClientPortalConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Construction diary 1 · Lamia Ali Driftyard · Driftyard'],
            [
                'owner_name' => 'Client Portal Construction diary 1 · Lamia Ali Driftyard · Driftyard',
                'entry_body' => 'Client Portal Construction diary 1 · Lamia Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 615.00 NPR. It belongs on the Diary · Driftyard book and is not reused by another application.',
                'witness_name' => 'Lamia Ali Driftyard',
                'attachment_ref' => 'Kathmandu File reference 1',
                'next_step' => 'Kathmandu Next step 1',
                'happened_at' => '2026-12-11 08:15:00'
            ]
        );
        ClientPortalConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Construction diary 2 · Kabir Akter Driftyard · Driftyard'],
            [
                'owner_name' => 'Client Portal Construction diary 2 · Kabir Akter Driftyard · Driftyard',
                'entry_body' => 'Client Portal Construction diary 2 · Kabir Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 639.00 NPR. It belongs on the Diary · Driftyard book and is not reused by another application.',
                'witness_name' => 'Kabir Akter Driftyard',
                'attachment_ref' => 'Kathmandu File reference 2',
                'next_step' => 'Kathmandu Next step 2',
                'happened_at' => '2026-12-12 09:15:00'
            ]
        );
        ClientPortalConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Construction diary 3 · Nusrat Ali Driftyard · Driftyard'],
            [
                'owner_name' => 'Client Portal Construction diary 3 · Nusrat Ali Driftyard · Driftyard',
                'entry_body' => 'Client Portal Construction diary 3 · Nusrat Ali Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 663.00 NPR. It belongs on the Diary · Driftyard book and is not reused by another application.',
                'witness_name' => 'Nusrat Ali Driftyard',
                'attachment_ref' => 'Kathmandu File reference 3',
                'next_step' => 'Kathmandu Next step 3',
                'happened_at' => '2026-12-13 10:15:00'
            ]
        );
        ClientPortalConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Construction diary 4 · Tariq Akter Driftyard · Driftyard'],
            [
                'owner_name' => 'Client Portal Construction diary 4 · Tariq Akter Driftyard · Driftyard',
                'entry_body' => 'Client Portal Construction diary 4 · Tariq Akter Driftyard · Driftyard is a construction row for Driftyard in Kathmandu, Nepal. The amount on this row is 687.00 NPR. It belongs on the Diary · Driftyard book and is not reused by another application.',
                'witness_name' => 'Tariq Akter Driftyard',
                'attachment_ref' => 'Kathmandu File reference 4',
                'next_step' => 'Kathmandu Next step 4',
                'happened_at' => '2026-12-14 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-construction-open'],
            [
                'title' => 'How Driftyard opens Client Portal Construction',
                'excerpt' => 'Driftyard in Kathmandu: For construction in Kathmandu, Driftyard uses Client Portal Construction instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Driftyard in Kathmandu runs Client Portal Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-construction-monday'],
            [
                'title' => 'Client Portal Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Client Portal Construction, then Money · Driftyard, then Diary · Driftyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
