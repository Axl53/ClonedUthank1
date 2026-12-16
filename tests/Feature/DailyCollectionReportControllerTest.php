<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionReportControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_generate_a_report_for_only_the_selected_date(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan();
        $augustScheduleId = $this->insertSchedule($loanId, '2026-08-01', 0);
        $septemberScheduleId = $this->insertSchedule($loanId, '2026-09-01', 0);
        $octoberScheduleId = $this->insertSchedule($loanId, '2026-10-01', 600);

        $paymentId = $this->insertPayment(800000001, '2026-10-12 09:10:00', 3000);
        $this->insertAllocation($paymentId, $octoberScheduleId, 600);
        $this->insertAllocation($paymentId, $septemberScheduleId, 1200);
        $this->insertAllocation($paymentId, $augustScheduleId, 1200);

        $sameDatePaymentId = $this->insertPayment(800000002, '2026-10-12 10:12:00', 1200);
        $this->insertAllocation($sameDatePaymentId, $octoberScheduleId, 1200);

        $otherDatePaymentId = $this->insertPayment(800000003, '2026-10-13 00:00:00', 9999);
        $this->insertAllocation($otherDatePaymentId, $octoberScheduleId, 9999);

        $response = $this->get(route('reports.daily-collection', ['date' => '2026-10-12']));

        $response->assertOk()
            ->assertSeeText('TIME')
            ->assertSeeText('DEBTOR NAME')
            ->assertSeeText('AMOUNT')
            ->assertSeeText('PAYMENT ALLOCATION')
            ->assertSeeText('9:10 AM')
            ->assertSeeText('10:12 AM')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('3,000.00')
            ->assertSeeText('Aug 2026 - 1,200.00 - Bal: 0.00')
            ->assertSeeText('Sep 2026 - 1,200.00 - Bal: 0.00')
            ->assertSeeText('Oct 2026 - 600.00 - Bal: 600.00')
            ->assertDontSeeText('9,999.00');

        $content = (string) $response->getContent();

        $this->assertSame(4, substr_count($content, 'scope="col"'));
        $this->assertTrue(
            strpos($content, 'Aug 2026') < strpos($content, 'Sep 2026')
                && strpos($content, 'Sep 2026') < strpos($content, 'Oct 2026'),
        );
    }

    public function test_the_report_page_prompts_for_a_date_before_showing_payments(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily-collection'))
            ->assertOk()
            ->assertSee('onclick="window.history.back()"', false)
            ->assertSee('type="date"', false)
            ->assertSeeText('Generate Report')
            ->assertSeeText('Select a date to generate the report.');
    }

    public function test_invalid_report_dates_return_a_validation_error(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily-collection', ['date' => 'not-a-date']))
            ->assertSessionHasErrors([
                'date' => 'The date field must match the format Y-m-d.',
            ]);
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

    private function insertSchedule(int $loanId, string $date, int $balance): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 1200,
            'principal' => 1000,
            'interest' => 200,
            'balance' => $balance,
        ]);
    }

    private function insertPayment(int $receiptNumber, string $paidAt, int $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => 'Ana Reyes',
        ]);
    }

    private function insertAllocation(int $paymentId, int $scheduleId, int $amount): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $amount,
            'interest' => 0,
        ]);
    }
}
