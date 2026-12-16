<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan();

        $response = $this->get('/loans');

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('monthly')
            ->assertSeeText('Principal')
            ->assertSeeText('Balance')
            ->assertSeeText('Filter Type')
            ->assertSee('onclick="window.history.back()"', false)
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_view_a_loans_payments(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan();
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-12-01',
            'payable' => 5500,
            'principal' => 5000,
            'interest' => 500,
            'balance' => 0,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-12-01 10:30:00',
            'method' => 'cash',
            'amount' => 5500,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 5500,
            'principal' => 5000,
            'interest' => 500,
        ]);

        $response = $this->get("/loans/{$loanId}");

        $response->assertOk()
            ->assertSeeText('2026-12-01')
            ->assertSeeText('800000001')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('5,500.00');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get('/loans/1')->assertNotFound();
    }

    private function insertLoan(): int
    {
        $debtorId = DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);

        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 30000,
            'terms' => 12,
            'interest_rate' => 18,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
