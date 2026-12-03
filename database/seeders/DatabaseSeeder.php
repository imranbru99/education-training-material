<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationTrainingMaterialRecord;
use App\Models\EducationTrainingMaterialParty;
use App\Models\EducationTrainingMaterialCash;
use App\Models\EducationTrainingMaterialCrew;
use App\Models\EducationTrainingMaterialSupply;
use App\Models\EducationTrainingMaterialDiary;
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
                'name' => 'Willowroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000399',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-training-material.test'],
            [
                'name' => 'Amara Adebayo Willowroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000003991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-training-material.test'],
            [
                'name' => 'Chika Abebe Willowroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000003992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowroom',
            'legal_name' => 'Willowroom Education Training Material',
            'tagline' => 'Education Training Material in Lagos',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '499 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000399',
            'company_email' => 'hello@education-training-material.test',
            'whatsapp' => '23400000399',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'WILL-0399',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationTrainingMaterialRecord::query()->updateOrCreate(
            ['student_code' => 'Education Training Material record 1 · Amara Adebayo Willowroom · Willowroom'],
            [
                'student_code' => 'Education Training Material record 1 · Amara Adebayo Willowroom · Willowroom',
                'course_name' => 'Amara Adebayo Willowroom',
                'session_on' => '2026-12-22',
                'owner_name' => 'Amara Adebayo Willowroom',
                'handler_name' => 'Amara Adebayo Willowroom',
                'tax_amount' => 2821.00
            ]
        );
        EducationTrainingMaterialRecord::query()->updateOrCreate(
            ['student_code' => 'Education Training Material record 2 · Chika Abebe Willowroom · Willowroom'],
            [
                'student_code' => 'Education Training Material record 2 · Chika Abebe Willowroom · Willowroom',
                'course_name' => 'Chika Abebe Willowroom',
                'session_on' => '2026-12-23',
                'owner_name' => 'Chika Abebe Willowroom',
                'handler_name' => 'Chika Abebe Willowroom',
                'tax_amount' => 2845.00
            ]
        );
        EducationTrainingMaterialRecord::query()->updateOrCreate(
            ['student_code' => 'Education Training Material record 3 · Kwame Adebayo Willowroom · Willowroom'],
            [
                'student_code' => 'Education Training Material record 3 · Kwame Adebayo Willowroom · Willowroom',
                'course_name' => 'Kwame Adebayo Willowroom',
                'session_on' => '2026-12-24',
                'owner_name' => 'Kwame Adebayo Willowroom',
                'handler_name' => 'Kwame Adebayo Willowroom',
                'tax_amount' => 2869.00
            ]
        );
        EducationTrainingMaterialRecord::query()->updateOrCreate(
            ['student_code' => 'Education Training Material record 4 · Amina Abebe Willowroom · Willowroom'],
            [
                'student_code' => 'Education Training Material record 4 · Amina Abebe Willowroom · Willowroom',
                'course_name' => 'Amina Abebe Willowroom',
                'session_on' => '2026-12-25',
                'owner_name' => 'Amina Abebe Willowroom',
                'handler_name' => 'Amina Abebe Willowroom',
                'tax_amount' => 2893.00
            ]
        );
        EducationTrainingMaterialParty::query()->updateOrCreate(
            ['learner_name' => 'Education Training Material party 1 · Jelani Adebayo Willowroom · Willowroom'],
            [
                'learner_name' => 'Education Training Material party 1 · Jelani Adebayo Willowroom · Willowroom',
                'guardian_name' => 'Jelani Adebayo Willowroom',
                'attendance_pct' => 41,
                'learner_note' => 'Education Training Material party 1 · Jelani Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2832.00 NGN. It belongs on the Accounts · Education Training Material book and is not reused by another application.',
                'since_on' => '2026-12-22',
                'money_amount' => 2832.00
            ]
        );
        EducationTrainingMaterialParty::query()->updateOrCreate(
            ['learner_name' => 'Education Training Material party 2 · Zuri Abebe Willowroom · Willowroom'],
            [
                'learner_name' => 'Education Training Material party 2 · Zuri Abebe Willowroom · Willowroom',
                'guardian_name' => 'Zuri Abebe Willowroom',
                'attendance_pct' => 46,
                'learner_note' => 'Education Training Material party 2 · Zuri Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2856.00 NGN. It belongs on the Accounts · Education Training Material book and is not reused by another application.',
                'since_on' => '2026-12-23',
                'money_amount' => 2856.00
            ]
        );
        EducationTrainingMaterialParty::query()->updateOrCreate(
            ['learner_name' => 'Education Training Material party 3 · Kofi Adebayo Willowroom · Willowroom'],
            [
                'learner_name' => 'Education Training Material party 3 · Kofi Adebayo Willowroom · Willowroom',
                'guardian_name' => 'Kofi Adebayo Willowroom',
                'attendance_pct' => 51,
                'learner_note' => 'Education Training Material party 3 · Kofi Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2880.00 NGN. It belongs on the Accounts · Education Training Material book and is not reused by another application.',
                'since_on' => '2026-12-24',
                'money_amount' => 2880.00
            ]
        );
        EducationTrainingMaterialParty::query()->updateOrCreate(
            ['learner_name' => 'Education Training Material party 4 · Ayo Abebe Willowroom · Willowroom'],
            [
                'learner_name' => 'Education Training Material party 4 · Ayo Abebe Willowroom · Willowroom',
                'guardian_name' => 'Ayo Abebe Willowroom',
                'attendance_pct' => 56,
                'learner_note' => 'Education Training Material party 4 · Ayo Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2904.00 NGN. It belongs on the Accounts · Education Training Material book and is not reused by another application.',
                'since_on' => '2026-12-25',
                'money_amount' => 2904.00
            ]
        );
        EducationTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Education Training Material cash 1 · Imani Adebayo Willowroom · Willowroom'],
            [
                'reference_code' => 'Education Training Material cash 1 · Imani Adebayo Willowroom · Willowroom',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'currency_code' => 'Lagos Currency 1',
                'due_on' => '2026-12-22',
                'money_state' => 'draft'
            ]
        );
        EducationTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Education Training Material cash 2 · Thabo Abebe Willowroom · Willowroom'],
            [
                'reference_code' => 'Education Training Material cash 2 · Thabo Abebe Willowroom · Willowroom',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'currency_code' => 'Lagos Currency 2',
                'due_on' => '2026-12-23',
                'money_state' => 'sent'
            ]
        );
        EducationTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Education Training Material cash 3 · Nia Adebayo Willowroom · Willowroom'],
            [
                'reference_code' => 'Education Training Material cash 3 · Nia Adebayo Willowroom · Willowroom',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'currency_code' => 'Lagos Currency 3',
                'due_on' => '2026-12-24',
                'money_state' => 'partial'
            ]
        );
        EducationTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Education Training Material cash 4 · Sefu Abebe Willowroom · Willowroom'],
            [
                'reference_code' => 'Education Training Material cash 4 · Sefu Abebe Willowroom · Willowroom',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'currency_code' => 'Lagos Currency 4',
                'due_on' => '2026-12-25',
                'money_state' => 'paid'
            ]
        );
        EducationTrainingMaterialCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Training Material crew 1 · Amara Adebayo Willowroom · Willowroom'],
            [
                'phone_no' => 'Education Training Material crew 1 · Amara Adebayo Willowroom · Willowroom',
                'hired_on' => '2026-12-22',
                'hours_week' => 41,
                'overtime_ok' => true,
                'badge_code' => 'Lagos Badge 1',
                'emergency_name' => 'Amara Adebayo Willowroom'
            ]
        );
        EducationTrainingMaterialCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Training Material crew 2 · Chika Abebe Willowroom · Willowroom'],
            [
                'phone_no' => 'Education Training Material crew 2 · Chika Abebe Willowroom · Willowroom',
                'hired_on' => '2026-12-23',
                'hours_week' => 46,
                'overtime_ok' => false,
                'badge_code' => 'Lagos Badge 2',
                'emergency_name' => 'Chika Abebe Willowroom'
            ]
        );
        EducationTrainingMaterialCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Training Material crew 3 · Kwame Adebayo Willowroom · Willowroom'],
            [
                'phone_no' => 'Education Training Material crew 3 · Kwame Adebayo Willowroom · Willowroom',
                'hired_on' => '2026-12-24',
                'hours_week' => 51,
                'overtime_ok' => true,
                'badge_code' => 'Lagos Badge 3',
                'emergency_name' => 'Kwame Adebayo Willowroom'
            ]
        );
        EducationTrainingMaterialCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Training Material crew 4 · Amina Abebe Willowroom · Willowroom'],
            [
                'phone_no' => 'Education Training Material crew 4 · Amina Abebe Willowroom · Willowroom',
                'hired_on' => '2026-12-25',
                'hours_week' => 56,
                'overtime_ok' => false,
                'badge_code' => 'Lagos Badge 4',
                'emergency_name' => 'Amina Abebe Willowroom'
            ]
        );
        EducationTrainingMaterialSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Training Material supply 1 · Jelani Adebayo Willowroom · Willowroom'],
            [
                'warehouse_name' => 'Education Training Material supply 1 · Jelani Adebayo Willowroom · Willowroom',
                'supply_note' => 'Education Training Material supply 1 · Jelani Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2865.00 NGN. It belongs on the Suppliers · Education Training Material book and is not reused by another application.',
                'currency_code' => 'Lagos Currency 1',
                'last_cost' => 2865.00,
                'lead_days' => 41,
                'quality_ok' => true
            ]
        );
        EducationTrainingMaterialSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Training Material supply 2 · Zuri Abebe Willowroom · Willowroom'],
            [
                'warehouse_name' => 'Education Training Material supply 2 · Zuri Abebe Willowroom · Willowroom',
                'supply_note' => 'Education Training Material supply 2 · Zuri Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2889.00 NGN. It belongs on the Suppliers · Education Training Material book and is not reused by another application.',
                'currency_code' => 'Lagos Currency 2',
                'last_cost' => 2889.00,
                'lead_days' => 46,
                'quality_ok' => false
            ]
        );
        EducationTrainingMaterialSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Training Material supply 3 · Kofi Adebayo Willowroom · Willowroom'],
            [
                'warehouse_name' => 'Education Training Material supply 3 · Kofi Adebayo Willowroom · Willowroom',
                'supply_note' => 'Education Training Material supply 3 · Kofi Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2913.00 NGN. It belongs on the Suppliers · Education Training Material book and is not reused by another application.',
                'currency_code' => 'Lagos Currency 3',
                'last_cost' => 2913.00,
                'lead_days' => 51,
                'quality_ok' => true
            ]
        );
        EducationTrainingMaterialSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Training Material supply 4 · Ayo Abebe Willowroom · Willowroom'],
            [
                'warehouse_name' => 'Education Training Material supply 4 · Ayo Abebe Willowroom · Willowroom',
                'supply_note' => 'Education Training Material supply 4 · Ayo Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2937.00 NGN. It belongs on the Suppliers · Education Training Material book and is not reused by another application.',
                'currency_code' => 'Lagos Currency 4',
                'last_cost' => 2937.00,
                'lead_days' => 56,
                'quality_ok' => false
            ]
        );
        EducationTrainingMaterialDiary::query()->updateOrCreate(
            ['location_name' => 'Education Training Material diary 1 · Imani Adebayo Willowroom · Willowroom'],
            [
                'location_name' => 'Education Training Material diary 1 · Imani Adebayo Willowroom · Willowroom',
                'entry_body' => 'Education Training Material diary 1 · Imani Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2876.00 NGN. It belongs on the Diary · Willowroom book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Imani Adebayo Willowroom',
                'attachment_ref' => 'Lagos File reference 1',
                'cost_impact' => 2876.00
            ]
        );
        EducationTrainingMaterialDiary::query()->updateOrCreate(
            ['location_name' => 'Education Training Material diary 2 · Thabo Abebe Willowroom · Willowroom'],
            [
                'location_name' => 'Education Training Material diary 2 · Thabo Abebe Willowroom · Willowroom',
                'entry_body' => 'Education Training Material diary 2 · Thabo Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2900.00 NGN. It belongs on the Diary · Willowroom book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Thabo Abebe Willowroom',
                'attachment_ref' => 'Lagos File reference 2',
                'cost_impact' => 2900.00
            ]
        );
        EducationTrainingMaterialDiary::query()->updateOrCreate(
            ['location_name' => 'Education Training Material diary 3 · Nia Adebayo Willowroom · Willowroom'],
            [
                'location_name' => 'Education Training Material diary 3 · Nia Adebayo Willowroom · Willowroom',
                'entry_body' => 'Education Training Material diary 3 · Nia Adebayo Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2924.00 NGN. It belongs on the Diary · Willowroom book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nia Adebayo Willowroom',
                'attachment_ref' => 'Lagos File reference 3',
                'cost_impact' => 2924.00
            ]
        );
        EducationTrainingMaterialDiary::query()->updateOrCreate(
            ['location_name' => 'Education Training Material diary 4 · Sefu Abebe Willowroom · Willowroom'],
            [
                'location_name' => 'Education Training Material diary 4 · Sefu Abebe Willowroom · Willowroom',
                'entry_body' => 'Education Training Material diary 4 · Sefu Abebe Willowroom · Willowroom is a education row for Willowroom in Lagos, Nigeria. The amount on this row is 2948.00 NGN. It belongs on the Diary · Willowroom book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Sefu Abebe Willowroom',
                'attachment_ref' => 'Lagos File reference 4',
                'cost_impact' => 2948.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-training-material-open'],
            [
                'title' => 'How Willowroom opens Education Training Material',
                'excerpt' => 'Willowroom\'s Education Training Material is the education record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Willowroom in Lagos runs Education Training Material from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-training-material-monday'],
            [
                'title' => 'Education Training Material Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Training Material, then Money · Willowroom, then Diary · Willowroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
