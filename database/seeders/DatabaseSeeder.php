<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeamCommunicationManufacturingRecord;
use App\Models\TeamCommunicationManufacturingParty;
use App\Models\TeamCommunicationManufacturingCash;
use App\Models\TeamCommunicationManufacturingCrew;
use App\Models\TeamCommunicationManufacturingSupply;
use App\Models\TeamCommunicationManufacturingDiary;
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
                'name' => 'Vividhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000198',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@team-communication-manufacturing.test'],
            [
                'name' => 'Elena Lind Vividhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000001981',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@team-communication-manufacturing.test'],
            [
                'name' => 'Jonas Keller Vividhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000001982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividhouse',
            'legal_name' => 'Vividhouse Team Communication Manufacturing',
            'tagline' => 'Team Communication Manufacturing in Dublin',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '298 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000198',
            'company_email' => 'hello@team-communication-manufacturing.test',
            'whatsapp' => '35300000198',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'VIVI-0198',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TeamCommunicationManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Team Communication Manufacturing record 1 · Elena Lind Vividhouse · Vividhouse'],
            [
                'work_order_no' => 'Team Communication Manufacturing record 1 · Elena Lind Vividhouse · Vividhouse',
                'batch_code' => 'Dublin Batch 1',
                'qty_good' => 20,
                'reference_code' => 'Dublin Reference 1',
                'condition_note' => 'Team Communication Manufacturing record 1 · Elena Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3802.00 EUR. It belongs on the Team Communication Manufacturing book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        TeamCommunicationManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Team Communication Manufacturing record 2 · Jonas Keller Vividhouse · Vividhouse'],
            [
                'work_order_no' => 'Team Communication Manufacturing record 2 · Jonas Keller Vividhouse · Vividhouse',
                'batch_code' => 'Dublin Batch 2',
                'qty_good' => 25,
                'reference_code' => 'Dublin Reference 2',
                'condition_note' => 'Team Communication Manufacturing record 2 · Jonas Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3826.00 EUR. It belongs on the Team Communication Manufacturing book and is not reused by another application.',
                'renewal_on' => '2026-12-11'
            ]
        );
        TeamCommunicationManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Team Communication Manufacturing record 3 · Ines Lind Vividhouse · Vividhouse'],
            [
                'work_order_no' => 'Team Communication Manufacturing record 3 · Ines Lind Vividhouse · Vividhouse',
                'batch_code' => 'Dublin Batch 3',
                'qty_good' => 30,
                'reference_code' => 'Dublin Reference 3',
                'condition_note' => 'Team Communication Manufacturing record 3 · Ines Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3850.00 EUR. It belongs on the Team Communication Manufacturing book and is not reused by another application.',
                'renewal_on' => '2026-12-12'
            ]
        );
        TeamCommunicationManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Team Communication Manufacturing record 4 · Hugo Keller Vividhouse · Vividhouse'],
            [
                'work_order_no' => 'Team Communication Manufacturing record 4 · Hugo Keller Vividhouse · Vividhouse',
                'batch_code' => 'Dublin Batch 4',
                'qty_good' => 35,
                'reference_code' => 'Dublin Reference 4',
                'condition_note' => 'Team Communication Manufacturing record 4 · Hugo Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3874.00 EUR. It belongs on the Team Communication Manufacturing book and is not reused by another application.',
                'renewal_on' => '2026-12-13'
            ]
        );
        TeamCommunicationManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Manufacturing party 1 · Greta Lind Vividhouse · Vividhouse'],
            [
                'account_name' => 'Team Communication Manufacturing party 1 · Greta Lind Vividhouse · Vividhouse',
                'contact_name' => 'Greta Lind Vividhouse',
                'city_name' => 'Greta Lind Vividhouse',
                'owner_name' => 'Greta Lind Vividhouse',
                'tax_amount' => 3813.00,
                'balance_due' => 3813.00
            ]
        );
        TeamCommunicationManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Manufacturing party 2 · Luca Keller Vividhouse · Vividhouse'],
            [
                'account_name' => 'Team Communication Manufacturing party 2 · Luca Keller Vividhouse · Vividhouse',
                'contact_name' => 'Luca Keller Vividhouse',
                'city_name' => 'Luca Keller Vividhouse',
                'owner_name' => 'Luca Keller Vividhouse',
                'tax_amount' => 3837.00,
                'balance_due' => 3837.00
            ]
        );
        TeamCommunicationManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Manufacturing party 3 · Freya Lind Vividhouse · Vividhouse'],
            [
                'account_name' => 'Team Communication Manufacturing party 3 · Freya Lind Vividhouse · Vividhouse',
                'contact_name' => 'Freya Lind Vividhouse',
                'city_name' => 'Freya Lind Vividhouse',
                'owner_name' => 'Freya Lind Vividhouse',
                'tax_amount' => 3861.00,
                'balance_due' => 3861.00
            ]
        );
        TeamCommunicationManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Manufacturing party 4 · Mateo Keller Vividhouse · Vividhouse'],
            [
                'account_name' => 'Team Communication Manufacturing party 4 · Mateo Keller Vividhouse · Vividhouse',
                'contact_name' => 'Mateo Keller Vividhouse',
                'city_name' => 'Mateo Keller Vividhouse',
                'owner_name' => 'Mateo Keller Vividhouse',
                'tax_amount' => 3885.00,
                'balance_due' => 3885.00
            ]
        );
        TeamCommunicationManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Manufacturing cash 1 · Clara Lind Vividhouse · Vividhouse'],
            [
                'payer_name' => 'Team Communication Manufacturing cash 1 · Clara Lind Vividhouse · Vividhouse',
                'issued_on' => '2026-12-10',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'late_fee' => 3824.00,
                'money_note' => 'Team Communication Manufacturing cash 1 · Clara Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3824.00 EUR. It belongs on the Money · Vividhouse book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Manufacturing cash 2 · Soren Keller Vividhouse · Vividhouse'],
            [
                'payer_name' => 'Team Communication Manufacturing cash 2 · Soren Keller Vividhouse · Vividhouse',
                'issued_on' => '2026-12-11',
                'method_name' => 'card',
                'money_state' => 'sent',
                'late_fee' => 3848.00,
                'money_note' => 'Team Communication Manufacturing cash 2 · Soren Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3848.00 EUR. It belongs on the Money · Vividhouse book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Manufacturing cash 3 · Petra Lind Vividhouse · Vividhouse'],
            [
                'payer_name' => 'Team Communication Manufacturing cash 3 · Petra Lind Vividhouse · Vividhouse',
                'issued_on' => '2026-12-12',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'late_fee' => 3872.00,
                'money_note' => 'Team Communication Manufacturing cash 3 · Petra Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3872.00 EUR. It belongs on the Money · Vividhouse book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Manufacturing cash 4 · Nolan Keller Vividhouse · Vividhouse'],
            [
                'payer_name' => 'Team Communication Manufacturing cash 4 · Nolan Keller Vividhouse · Vividhouse',
                'issued_on' => '2026-12-13',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'late_fee' => 3896.00,
                'money_note' => 'Team Communication Manufacturing cash 4 · Nolan Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3896.00 EUR. It belongs on the Money · Vividhouse book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Manufacturing crew 1 · Elena Lind Vividhouse · Vividhouse'],
            [
                'role_title' => 'Team Communication Manufacturing crew 1 · Elena Lind Vividhouse · Vividhouse',
                'hourly_rate' => 3835.00,
                'phone_no' => 'Dublin Phone 1',
                'hired_on' => '2026-12-10',
                'skill_name' => 'Elena Lind Vividhouse',
                'review_on' => '2026-12-10'
            ]
        );
        TeamCommunicationManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Manufacturing crew 2 · Jonas Keller Vividhouse · Vividhouse'],
            [
                'role_title' => 'Team Communication Manufacturing crew 2 · Jonas Keller Vividhouse · Vividhouse',
                'hourly_rate' => 3859.00,
                'phone_no' => 'Dublin Phone 2',
                'hired_on' => '2026-12-11',
                'skill_name' => 'Jonas Keller Vividhouse',
                'review_on' => '2026-12-11'
            ]
        );
        TeamCommunicationManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Manufacturing crew 3 · Ines Lind Vividhouse · Vividhouse'],
            [
                'role_title' => 'Team Communication Manufacturing crew 3 · Ines Lind Vividhouse · Vividhouse',
                'hourly_rate' => 3883.00,
                'phone_no' => 'Dublin Phone 3',
                'hired_on' => '2026-12-12',
                'skill_name' => 'Ines Lind Vividhouse',
                'review_on' => '2026-12-12'
            ]
        );
        TeamCommunicationManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Manufacturing crew 4 · Hugo Keller Vividhouse · Vividhouse'],
            [
                'role_title' => 'Team Communication Manufacturing crew 4 · Hugo Keller Vividhouse · Vividhouse',
                'hourly_rate' => 3907.00,
                'phone_no' => 'Dublin Phone 4',
                'hired_on' => '2026-12-13',
                'skill_name' => 'Hugo Keller Vividhouse',
                'review_on' => '2026-12-13'
            ]
        );
        TeamCommunicationManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Manufacturing supply 1 · Greta Lind Vividhouse · Vividhouse'],
            [
                'item_name' => 'Team Communication Manufacturing supply 1 · Greta Lind Vividhouse · Vividhouse',
                'pack_qty' => 20,
                'last_cost' => 3846.00,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Lind Vividhouse',
                'supply_note' => 'Team Communication Manufacturing supply 1 · Greta Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3846.00 EUR. It belongs on the Suppliers · Team Communication Manufacturing book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Manufacturing supply 2 · Luca Keller Vividhouse · Vividhouse'],
            [
                'item_name' => 'Team Communication Manufacturing supply 2 · Luca Keller Vividhouse · Vividhouse',
                'pack_qty' => 25,
                'last_cost' => 3870.00,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Keller Vividhouse',
                'supply_note' => 'Team Communication Manufacturing supply 2 · Luca Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3870.00 EUR. It belongs on the Suppliers · Team Communication Manufacturing book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Manufacturing supply 3 · Freya Lind Vividhouse · Vividhouse'],
            [
                'item_name' => 'Team Communication Manufacturing supply 3 · Freya Lind Vividhouse · Vividhouse',
                'pack_qty' => 30,
                'last_cost' => 3894.00,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Lind Vividhouse',
                'supply_note' => 'Team Communication Manufacturing supply 3 · Freya Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3894.00 EUR. It belongs on the Suppliers · Team Communication Manufacturing book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Manufacturing supply 4 · Mateo Keller Vividhouse · Vividhouse'],
            [
                'item_name' => 'Team Communication Manufacturing supply 4 · Mateo Keller Vividhouse · Vividhouse',
                'pack_qty' => 35,
                'last_cost' => 3918.00,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Keller Vividhouse',
                'supply_note' => 'Team Communication Manufacturing supply 4 · Mateo Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3918.00 EUR. It belongs on the Suppliers · Team Communication Manufacturing book and is not reused by another application.'
            ]
        );
        TeamCommunicationManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Manufacturing diary 1 · Clara Lind Vividhouse · Vividhouse'],
            [
                'owner_name' => 'Team Communication Manufacturing diary 1 · Clara Lind Vividhouse · Vividhouse',
                'closed_flag' => true,
                'entry_body' => 'Team Communication Manufacturing diary 1 · Clara Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3857.00 EUR. It belongs on the Diary · Vividhouse book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Dublin File reference 1',
                'happened_on' => '2026-12-10'
            ]
        );
        TeamCommunicationManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Manufacturing diary 2 · Soren Keller Vividhouse · Vividhouse'],
            [
                'owner_name' => 'Team Communication Manufacturing diary 2 · Soren Keller Vividhouse · Vividhouse',
                'closed_flag' => false,
                'entry_body' => 'Team Communication Manufacturing diary 2 · Soren Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3881.00 EUR. It belongs on the Diary · Vividhouse book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Dublin File reference 2',
                'happened_on' => '2026-12-11'
            ]
        );
        TeamCommunicationManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Manufacturing diary 3 · Petra Lind Vividhouse · Vividhouse'],
            [
                'owner_name' => 'Team Communication Manufacturing diary 3 · Petra Lind Vividhouse · Vividhouse',
                'closed_flag' => true,
                'entry_body' => 'Team Communication Manufacturing diary 3 · Petra Lind Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3905.00 EUR. It belongs on the Diary · Vividhouse book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Dublin File reference 3',
                'happened_on' => '2026-12-12'
            ]
        );
        TeamCommunicationManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Manufacturing diary 4 · Nolan Keller Vividhouse · Vividhouse'],
            [
                'owner_name' => 'Team Communication Manufacturing diary 4 · Nolan Keller Vividhouse · Vividhouse',
                'closed_flag' => false,
                'entry_body' => 'Team Communication Manufacturing diary 4 · Nolan Keller Vividhouse · Vividhouse is a manufacturing row for Vividhouse in Dublin, Ireland. The amount on this row is 3929.00 EUR. It belongs on the Diary · Vividhouse book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Dublin File reference 4',
                'happened_on' => '2026-12-13'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'team-communication-manufacturing-open'],
            [
                'title' => 'How Vividhouse opens Team Communication Manufacturing',
                'excerpt' => 'Dublin is where Vividhouse put Team Communication Manufacturing. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Vividhouse in Dublin runs Team Communication Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'team-communication-manufacturing-monday'],
            [
                'title' => 'Team Communication Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Team Communication Manufacturing, then Money · Vividhouse, then Diary · Vividhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
