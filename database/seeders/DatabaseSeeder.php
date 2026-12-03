<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalExpenseRecord;
use App\Models\ProfessionalExpenseParty;
use App\Models\ProfessionalExpenseCash;
use App\Models\ProfessionalExpenseCrew;
use App\Models\ProfessionalExpenseSupply;
use App\Models\ProfessionalExpenseDiary;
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
                'name' => 'Kindredfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000676',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-expense.test'],
            [
                'name' => 'Amara Mwangi Kindredfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000006761',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-expense.test'],
            [
                'name' => 'Chika Okeke Kindredfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000006762',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredfield',
            'legal_name' => 'Kindredfield Professional Expense',
            'tagline' => 'Professional Expense in Accra',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '776 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000676',
            'company_email' => 'hello@professional-expense.test',
            'whatsapp' => '23300000676',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'KIND-0676',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalExpenseRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Expense record 1 · Amara Mwangi Kindredfield · Kindredfield'],
            [
                'matter_code' => 'Professional Expense record 1 · Amara Mwangi Kindredfield · Kindredfield',
                'opened_on' => '2026-12-02',
                'hours_logged' => 3284.00,
                'reference_code' => 'Accra Reference 1',
                'approved_flag' => true,
                'sequence_no' => 48
            ]
        );
        ProfessionalExpenseRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Expense record 2 · Chika Okeke Kindredfield · Kindredfield'],
            [
                'matter_code' => 'Professional Expense record 2 · Chika Okeke Kindredfield · Kindredfield',
                'opened_on' => '2026-12-03',
                'hours_logged' => 3308.00,
                'reference_code' => 'Accra Reference 2',
                'approved_flag' => false,
                'sequence_no' => 53
            ]
        );
        ProfessionalExpenseRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Expense record 3 · Kwame Mwangi Kindredfield · Kindredfield'],
            [
                'matter_code' => 'Professional Expense record 3 · Kwame Mwangi Kindredfield · Kindredfield',
                'opened_on' => '2026-12-04',
                'hours_logged' => 3332.00,
                'reference_code' => 'Accra Reference 3',
                'approved_flag' => true,
                'sequence_no' => 58
            ]
        );
        ProfessionalExpenseRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Expense record 4 · Amina Okeke Kindredfield · Kindredfield'],
            [
                'matter_code' => 'Professional Expense record 4 · Amina Okeke Kindredfield · Kindredfield',
                'opened_on' => '2026-12-05',
                'hours_logged' => 3356.00,
                'reference_code' => 'Accra Reference 4',
                'approved_flag' => false,
                'sequence_no' => 63
            ]
        );
        ProfessionalExpenseParty::query()->updateOrCreate(
            ['account_name' => 'Professional Expense party 1 · Jelani Mwangi Kindredfield · Kindredfield'],
            [
                'account_name' => 'Professional Expense party 1 · Jelani Mwangi Kindredfield · Kindredfield',
                'contact_name' => 'Jelani Mwangi Kindredfield',
                'owner_name' => 'Jelani Mwangi Kindredfield',
                'quantity_count' => 48,
                'money_amount' => 3295.00,
                'window_end' => '2026-12-02 08:15:00'
            ]
        );
        ProfessionalExpenseParty::query()->updateOrCreate(
            ['account_name' => 'Professional Expense party 2 · Zuri Okeke Kindredfield · Kindredfield'],
            [
                'account_name' => 'Professional Expense party 2 · Zuri Okeke Kindredfield · Kindredfield',
                'contact_name' => 'Zuri Okeke Kindredfield',
                'owner_name' => 'Zuri Okeke Kindredfield',
                'quantity_count' => 53,
                'money_amount' => 3319.00,
                'window_end' => '2026-12-03 09:15:00'
            ]
        );
        ProfessionalExpenseParty::query()->updateOrCreate(
            ['account_name' => 'Professional Expense party 3 · Kofi Mwangi Kindredfield · Kindredfield'],
            [
                'account_name' => 'Professional Expense party 3 · Kofi Mwangi Kindredfield · Kindredfield',
                'contact_name' => 'Kofi Mwangi Kindredfield',
                'owner_name' => 'Kofi Mwangi Kindredfield',
                'quantity_count' => 58,
                'money_amount' => 3343.00,
                'window_end' => '2026-12-04 10:15:00'
            ]
        );
        ProfessionalExpenseParty::query()->updateOrCreate(
            ['account_name' => 'Professional Expense party 4 · Ayo Okeke Kindredfield · Kindredfield'],
            [
                'account_name' => 'Professional Expense party 4 · Ayo Okeke Kindredfield · Kindredfield',
                'contact_name' => 'Ayo Okeke Kindredfield',
                'owner_name' => 'Ayo Okeke Kindredfield',
                'quantity_count' => 63,
                'money_amount' => 3367.00,
                'window_end' => '2026-12-05 11:15:00'
            ]
        );
        ProfessionalExpenseCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Expense cash 1 · Imani Mwangi Kindredfield · Kindredfield'],
            [
                'payer_name' => 'Professional Expense cash 1 · Imani Mwangi Kindredfield · Kindredfield',
                'due_on' => '2026-12-02',
                'net_amount' => 3306.00,
                'tax_amount' => 3306.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-02'
            ]
        );
        ProfessionalExpenseCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Expense cash 2 · Thabo Okeke Kindredfield · Kindredfield'],
            [
                'payer_name' => 'Professional Expense cash 2 · Thabo Okeke Kindredfield · Kindredfield',
                'due_on' => '2026-12-03',
                'net_amount' => 3330.00,
                'tax_amount' => 3330.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-03'
            ]
        );
        ProfessionalExpenseCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Expense cash 3 · Nia Mwangi Kindredfield · Kindredfield'],
            [
                'payer_name' => 'Professional Expense cash 3 · Nia Mwangi Kindredfield · Kindredfield',
                'due_on' => '2026-12-04',
                'net_amount' => 3354.00,
                'tax_amount' => 3354.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-04'
            ]
        );
        ProfessionalExpenseCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Expense cash 4 · Sefu Okeke Kindredfield · Kindredfield'],
            [
                'payer_name' => 'Professional Expense cash 4 · Sefu Okeke Kindredfield · Kindredfield',
                'due_on' => '2026-12-05',
                'net_amount' => 3378.00,
                'tax_amount' => 3378.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-05'
            ]
        );
        ProfessionalExpenseCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Expense crew 1 · Amara Mwangi Kindredfield · Kindredfield'],
            [
                'role_title' => 'Professional Expense crew 1 · Amara Mwangi Kindredfield · Kindredfield',
                'hourly_rate' => 3317.00,
                'phone_no' => 'Accra Phone 1',
                'skill_name' => 'Amara Mwangi Kindredfield',
                'crew_note' => 'Professional Expense crew 1 · Amara Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3317.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Amara Mwangi Kindredfield'
            ]
        );
        ProfessionalExpenseCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Expense crew 2 · Chika Okeke Kindredfield · Kindredfield'],
            [
                'role_title' => 'Professional Expense crew 2 · Chika Okeke Kindredfield · Kindredfield',
                'hourly_rate' => 3341.00,
                'phone_no' => 'Accra Phone 2',
                'skill_name' => 'Chika Okeke Kindredfield',
                'crew_note' => 'Professional Expense crew 2 · Chika Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3341.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Chika Okeke Kindredfield'
            ]
        );
        ProfessionalExpenseCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Expense crew 3 · Kwame Mwangi Kindredfield · Kindredfield'],
            [
                'role_title' => 'Professional Expense crew 3 · Kwame Mwangi Kindredfield · Kindredfield',
                'hourly_rate' => 3365.00,
                'phone_no' => 'Accra Phone 3',
                'skill_name' => 'Kwame Mwangi Kindredfield',
                'crew_note' => 'Professional Expense crew 3 · Kwame Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3365.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Kwame Mwangi Kindredfield'
            ]
        );
        ProfessionalExpenseCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Expense crew 4 · Amina Okeke Kindredfield · Kindredfield'],
            [
                'role_title' => 'Professional Expense crew 4 · Amina Okeke Kindredfield · Kindredfield',
                'hourly_rate' => 3389.00,
                'phone_no' => 'Accra Phone 4',
                'skill_name' => 'Amina Okeke Kindredfield',
                'crew_note' => 'Professional Expense crew 4 · Amina Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3389.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Amina Okeke Kindredfield'
            ]
        );
        ProfessionalExpenseSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Expense supply 1 · Jelani Mwangi Kindredfield · Kindredfield'],
            [
                'item_name' => 'Professional Expense supply 1 · Jelani Mwangi Kindredfield · Kindredfield',
                'pack_qty' => 48,
                'lead_days' => 48,
                'contract_until' => '2026-12-02',
                'supply_note' => 'Professional Expense supply 1 · Jelani Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3328.00 GHS. It belongs on the Suppliers · Professional Expense book and is not reused by another application.',
                'currency_code' => 'Accra Currency 1'
            ]
        );
        ProfessionalExpenseSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Expense supply 2 · Zuri Okeke Kindredfield · Kindredfield'],
            [
                'item_name' => 'Professional Expense supply 2 · Zuri Okeke Kindredfield · Kindredfield',
                'pack_qty' => 53,
                'lead_days' => 53,
                'contract_until' => '2026-12-03',
                'supply_note' => 'Professional Expense supply 2 · Zuri Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3352.00 GHS. It belongs on the Suppliers · Professional Expense book and is not reused by another application.',
                'currency_code' => 'Accra Currency 2'
            ]
        );
        ProfessionalExpenseSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Expense supply 3 · Kofi Mwangi Kindredfield · Kindredfield'],
            [
                'item_name' => 'Professional Expense supply 3 · Kofi Mwangi Kindredfield · Kindredfield',
                'pack_qty' => 58,
                'lead_days' => 58,
                'contract_until' => '2026-12-04',
                'supply_note' => 'Professional Expense supply 3 · Kofi Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3376.00 GHS. It belongs on the Suppliers · Professional Expense book and is not reused by another application.',
                'currency_code' => 'Accra Currency 3'
            ]
        );
        ProfessionalExpenseSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Expense supply 4 · Ayo Okeke Kindredfield · Kindredfield'],
            [
                'item_name' => 'Professional Expense supply 4 · Ayo Okeke Kindredfield · Kindredfield',
                'pack_qty' => 63,
                'lead_days' => 63,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Professional Expense supply 4 · Ayo Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3400.00 GHS. It belongs on the Suppliers · Professional Expense book and is not reused by another application.',
                'currency_code' => 'Accra Currency 4'
            ]
        );
        ProfessionalExpenseDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Expense diary 1 · Imani Mwangi Kindredfield · Kindredfield'],
            [
                'owner_name' => 'Professional Expense diary 1 · Imani Mwangi Kindredfield · Kindredfield',
                'entry_body' => 'Professional Expense diary 1 · Imani Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3339.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'witness_name' => 'Imani Mwangi Kindredfield',
                'next_step' => 'Accra Next step 1',
                'diary_note' => 'Professional Expense diary 1 · Imani Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3339.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'happened_on' => '2026-12-02'
            ]
        );
        ProfessionalExpenseDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Expense diary 2 · Thabo Okeke Kindredfield · Kindredfield'],
            [
                'owner_name' => 'Professional Expense diary 2 · Thabo Okeke Kindredfield · Kindredfield',
                'entry_body' => 'Professional Expense diary 2 · Thabo Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3363.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'witness_name' => 'Thabo Okeke Kindredfield',
                'next_step' => 'Accra Next step 2',
                'diary_note' => 'Professional Expense diary 2 · Thabo Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3363.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'happened_on' => '2026-12-03'
            ]
        );
        ProfessionalExpenseDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Expense diary 3 · Nia Mwangi Kindredfield · Kindredfield'],
            [
                'owner_name' => 'Professional Expense diary 3 · Nia Mwangi Kindredfield · Kindredfield',
                'entry_body' => 'Professional Expense diary 3 · Nia Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3387.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'witness_name' => 'Nia Mwangi Kindredfield',
                'next_step' => 'Accra Next step 3',
                'diary_note' => 'Professional Expense diary 3 · Nia Mwangi Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3387.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'happened_on' => '2026-12-04'
            ]
        );
        ProfessionalExpenseDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Expense diary 4 · Sefu Okeke Kindredfield · Kindredfield'],
            [
                'owner_name' => 'Professional Expense diary 4 · Sefu Okeke Kindredfield · Kindredfield',
                'entry_body' => 'Professional Expense diary 4 · Sefu Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3411.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'witness_name' => 'Sefu Okeke Kindredfield',
                'next_step' => 'Accra Next step 4',
                'diary_note' => 'Professional Expense diary 4 · Sefu Okeke Kindredfield · Kindredfield is a professional services row for Kindredfield in Accra, Ghana. The amount on this row is 3411.00 GHS. It belongs on the Diary · Kindredfield book and is not reused by another application.',
                'happened_on' => '2026-12-05'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-expense-open'],
            [
                'title' => 'How Kindredfield opens Professional Expense',
                'excerpt' => 'Professional Expense at Kindredfield is how a Accra office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Kindredfield in Accra runs Professional Expense from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-expense-monday'],
            [
                'title' => 'Professional Expense Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Expense, then Money · Kindredfield, then Diary · Kindredfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
