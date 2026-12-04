<?php

namespace Tests\Feature;

use App\Models\SaleInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetailSaleReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_retail_sale_report_page_renders_invoice_and_date_filters(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.retail-sale'));

        $response->assertOk();
        $response->assertSee('From:');
        $response->assertSee('To:');
        $response->assertSee('Enter Invoice No');
        $response->assertSee('Select Report');
        $response->assertSee('Retail Sale Report');
    }

    public function test_retail_sale_report_returns_date_range_grouped_by_date(): void
    {
        $user = User::factory()->create();

        $first = $this->createInvoice($user, 'retail', 'First Customer', '2026-12-01');
        $second = $this->createInvoice($user, 'retail', 'Second Customer', '2026-12-01');
        $this->createInvoice($user, 'retail', 'Outside Customer', '2026-11-01');
        $this->createInvoice($user, 'credit', 'Credit Customer', '2026-12-01');

        $response = $this->actingAs($user)->postJson(route('reports.retail-sale.search'), [
            'apply_date' => true,
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-01',
        ]);

        $response->assertOk();
        $rows = $response->json('rows');

        $this->assertCount(2, $rows);
        $this->assertSame([$first->id, $second->id], array_column($rows, 'id'));
    }

    public function test_retail_sale_report_uses_business_timezone_for_calendar_day(): void
    {
        $user = User::factory()->create();

        // 19:40 UTC on 4 Dec is 00:40 on 5 Dec in Asia/Karachi.
        $invoice = $this->createInvoice($user, 'retail', 'Late Night Customer', '2026-12-04 19:40:10');

        $onLocalDay = $this->actingAs($user)->postJson(route('reports.retail-sale.search'), [
            'apply_date' => true,
            'from_date' => '2026-12-05',
            'to_date' => '2026-12-05',
        ]);
        $onLocalDay->assertOk();
        $this->assertSame([$invoice->id], array_column($onLocalDay->json('rows'), 'id'));

        $onPreviousUtcDay = $this->actingAs($user)->postJson(route('reports.retail-sale.search'), [
            'apply_date' => true,
            'from_date' => '2026-12-04',
            'to_date' => '2026-12-04',
        ]);
        $onPreviousUtcDay->assertOk();
        $this->assertCount(0, $onPreviousUtcDay->json('rows'));
    }

    public function test_retail_sale_report_filters_by_invoice_number_only(): void
    {
        $user = User::factory()->create();

        $invoice = $this->createInvoice($user, 'retail', 'Selected Customer', '2026-11-01');
        $this->createInvoice($user, 'retail', 'Other Customer', '2026-12-01');

        $response = $this->actingAs($user)->postJson(route('reports.retail-sale.search'), [
            'apply_date' => true,
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-01',
            'invoice_no' => $invoice->id,
        ]);

        $response->assertOk();
        $rows = $response->json('rows');

        $this->assertCount(1, $rows);
        $this->assertSame($invoice->id, $rows[0]['id']);
        $this->assertSame('Selected Customer', $rows[0]['customer_name']);
    }

    private function createInvoice(User $user, string $type, string $customer, string $date): SaleInvoice
    {
        $invoice = SaleInvoice::create([
            'user_id' => $user->id,
            'invoice_type' => $type,
            'customer_name' => $customer,
            'total_ctns' => 1,
            'total_pcs' => 2,
            'total_amount' => 100,
            'other_expenses' => 0,
            'adj_amount' => 0,
            'net_amount' => 100,
        ]);

        $timestamp = strlen($date) === 10 ? $date.' 10:00:00' : $date;

        $invoice->forceFill([
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ])->save();

        return $invoice;
    }
}
