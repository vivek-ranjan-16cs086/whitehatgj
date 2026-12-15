<?php

namespace Database\Seeders;

use App\Models\Scheme;
use Illuminate\Database\Seeder;

class SchemeSeeder extends Seeder
{
    public function run(): void
    {
        Scheme::firstOrCreate(['slug' => 'gopinath-gold-plan-11'], ['name' => 'Gold Purchase Plan · 11 Months', 'summary' => 'Make 11 monthly contributions towards a jewellery purchase. The call discussed an additional company contribution at maturity; the exact amount and terms require confirmation.', 'duration_months' => 11, 'monthly_amount' => null, 'due_day' => 5, 'company_benefit' => 'Concept discussed: company contributes one additional month. Exact maturity calculation and eligibility must be confirmed before enrolment.', 'terms' => 'Subject to final client-approved scheme terms. Confirm payment dates, missed installments, cancellation, maturity and redemption with the store.', 'is_active' => true]);
        Scheme::firstOrCreate(['slug' => 'gopinath-gold-plan-12'], ['name' => 'Gold Purchase Plan · 12 Months', 'summary' => 'Build your jewellery savings over 12 monthly contributions. The call discussed a matching-charge benefit; exact eligibility and terms require confirmation.', 'duration_months' => 12, 'monthly_amount' => null, 'due_day' => 5, 'company_benefit' => 'Concept discussed: matching charges waived. Applicable products, exclusions and terms must be confirmed before enrolment.', 'terms' => 'Subject to final client-approved scheme terms. Confirm payment dates, missed installments, cancellation, maturity and redemption with the store.', 'is_active' => true]);
    }
}
