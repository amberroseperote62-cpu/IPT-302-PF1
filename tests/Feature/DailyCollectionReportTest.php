<?php

namespace Tests\Feature;

use App\Models\Debtor;
use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyCollectionReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_daily_collection_page_renders_prompt_without_date(): void
    {
        $response = $this->get(route('reports.daily-collection'));

        $response->assertStatus(200);
        $response->assertSee('Daily Collection Report');
        $response->assertSee('Generate');
        $response->assertSee('Go');
        $response->assertSee('Select a date and click');
    }

    public function test_daily_collection_filters_payments_by_selected_date(): void
    {
        $virgilio = Debtor::create([
            'name' => 'VIRGILIO ASOTIGUE',
            'address' => 'Cebu City',
            'phone' => '09170000001',
            'credit_limit' => 50000,
        ]);

        $rebecca = Debtor::create([
            'name' => 'REBECCA MALMIS',
            'address' => 'Mandaue City',
            'phone' => '09170000002',
            'credit_limit' => 30000,
        ]);

        $loan1 = Loan::create([
            'debtor_id' => $virgilio->id,
            'type' => 'Personal',
            'terms' => '12',
            'principal' => 10000,
        ]);

        $loan2 = Loan::create([
            'debtor_id' => $rebecca->id,
            'type' => 'Personal',
            'terms' => '6',
            'principal' => 5000,
        ]);

        $payment1 = Payment::create([
            'loan_id' => $loan1->id,
            'paid_at' => '2026-12-16',
            'or_no' => 'OR-001',
            'payee' => 'VIRGILIO ASOTIGUE',
            'amount' => 3000,
            'payment_allocation' => "Aug 2026 1200 Bal: 0\nSep 2026 1200 Bal: 0\nOct 2026 600 Bal: 600",
        ]);
        $payment1->forceFill(['created_at' => '2026-12-16 09:10:00'])->save();

        // Payment on another day should NOT appear
        Payment::create([
            'loan_id' => $loan2->id,
            'paid_at' => '2026-12-15',
            'or_no' => 'OR-002',
            'payee' => 'REBECCA MALMIS',
            'amount' => 1200,
            'payment_allocation' => 'Oct 2026 1200 Bal: 0',
        ]);

        $response = $this->get(route('reports.daily-collection', ['date' => '2026-12-16']));

        $response->assertStatus(200);
        $response->assertSee('9:10 AM');
        $response->assertSee((string) $loan1->id);
        $response->assertSee('VIRGILIO ASOTIGUE');
        $response->assertSee('3,000.00');
        $response->assertSee('Aug 2026 1200 Bal: 0');
        $response->assertDontSee('REBECCA MALMIS');
    }

    public function test_daily_collection_search_filters_by_debtor_or_loan_id(): void
    {
        $virgilio = Debtor::create(['name' => 'VIRGILIO ASOTIGUE']);
        $rebecca = Debtor::create(['name' => 'REBECCA MALMIS']);

        $loan1 = Loan::create([
            'debtor_id' => $virgilio->id,
            'type' => 'Personal',
            'terms' => '12',
            'principal' => 10000,
        ]);

        $loan2 = Loan::create([
            'debtor_id' => $rebecca->id,
            'type' => 'Personal',
            'terms' => '6',
            'principal' => 5000,
        ]);

        Payment::create([
            'loan_id' => $loan1->id,
            'paid_at' => '2026-12-16',
            'or_no' => 'OR-001',
            'payee' => 'VIRGILIO ASOTIGUE',
            'amount' => 3000,
        ]);

        Payment::create([
            'loan_id' => $loan2->id,
            'paid_at' => '2026-12-16',
            'or_no' => 'OR-002',
            'payee' => 'REBECCA MALMIS',
            'amount' => 1200,
        ]);

        $response = $this->get(route('reports.daily-collection', [
            'date' => '2026-12-16',
            'search' => 'REBECCA',
        ]));

        $response->assertStatus(200);
        $response->assertSee('REBECCA MALMIS');
        $response->assertSee('1,200.00');
        $response->assertDontSee('VIRGILIO ASOTIGUE');

        // Also verify searching by loan ID
        $loanSearchResponse = $this->get(route('reports.daily-collection', [
            'date' => '2026-12-16',
            'search' => (string) $loan1->id,
        ]));

        $loanSearchResponse->assertStatus(200);
        $loanSearchResponse->assertSee('VIRGILIO ASOTIGUE');
        $loanSearchResponse->assertDontSee('REBECCA MALMIS');
    }
}
