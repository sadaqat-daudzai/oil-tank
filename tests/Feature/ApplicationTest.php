<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_are_sent_to_login_and_can_authenticate(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('oil-terminal', false)->assertSee('oil-tank', false)->assertSee('حاجی بابا پطرول پمپ');
        $this->post(route('login.store'), ['email' => 'admin@otms.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_can_create_a_customer(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->post(route('customers.store'), [
            'name' => 'Kabul Transport', 'phone' => '0700000000', 'type' => 'company',
            'opening_balance' => 500, 'credit_limit' => 50000, 'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('customers', ['name' => 'Kabul Transport', 'customer_code' => 'CUS-00001']);
        $this->assertFalse(Schema::hasColumn('customers', 'father_company'));
    }

    public function test_invoice_and_partial_payment_update_liability(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = Customer::create(['customer_code' => 'CUS-00001', 'name' => 'Test Customer', 'type' => 'regular', 'opening_balance' => 100, 'is_active' => true]);

        $this->actingAs($admin)->post(route('invoices.store'), [
            'invoice_date' => now()->toDateString(), 'customer_id' => $customer->id, 'oil_type' => 'Diesel',
            'quantity' => 100, 'unit_type' => 'liter', 'unit_price' => 80, 'discount' => 500,
            'initial_paid' => 2000, 'payment_method' => 'cash',
        ])->assertSessionHasErrors('payment_method');

        $this->actingAs($admin)->post(route('invoices.store'), [
            'invoice_date' => now()->toDateString(), 'customer_id' => $customer->id, 'oil_type' => 'Diesel',
            'quantity' => 100, 'unit_type' => 'liter', 'unit_price' => 80, 'discount' => 500,
            'initial_paid' => 2000, 'payment_method' => 'bank',
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->assertSame('partial', $invoice->status);
        $this->assertEquals(7500, $invoice->total_amount);
        $this->assertEquals(5500, $invoice->remaining_amount);
        $this->assertEquals(5600, $customer->fresh()->balance);
        $this->actingAs($admin)->get(route('invoices.print', $invoice))->assertOk()->assertSee($customer->customer_code);

        $this->actingAs($admin)->post(route('liabilities.payment.store', $customer), [
            'amount' => 5600, 'notes' => 'Full customer balance',
        ])->assertRedirect();

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertEquals(0, $customer->fresh()->balance);
        $this->assertCount(2, Payment::all());
        $this->assertDatabaseHas('payment_allocations', ['allocation_type' => 'opening_balance', 'amount' => 100]);
        $this->assertDatabaseHas('payment_allocations', ['invoice_id' => $invoice->id, 'amount' => 5500]);
    }

    public function test_sales_user_cannot_access_accounting_or_admin_pages(): void
    {
        $sales = User::where('role', 'sales')->firstOrFail();
        $customer = Customer::create(['customer_code' => 'CUS-00001', 'name' => 'Restricted Customer', 'type' => 'regular', 'opening_balance' => 10, 'is_active' => true]);
        $this->assertFalse(Route::has('payments.index'));
        $this->actingAs($sales)->get(route('liabilities.payment.create', $customer))->assertForbidden();
        $this->actingAs($sales)->get(route('settings.edit'))->assertForbidden();
        $this->actingAs($sales)->get(route('invoices.create'))->assertOk();
    }

    public function test_language_switch_persists_locale(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('locale', 'ps'))->assertRedirect();
        $this->assertSame('ps', $admin->fresh()->locale);
        $this->assertSame('ps', session('locale'));
        $this->actingAs($admin)->get(route('locale', 'en'))->assertNotFound();

        $this->actingAs($admin)->put(route('settings.update'), [
            'company_name' => 'حاجی بابا پطرول پمپ', 'company_address' => 'Kabul', 'company_phone' => '0700',
            'company_email' => 'info@example.com', 'invoice_prefix' => 'INV', 'invoice_footer' => 'Footer', 'currency' => 'AFN',
            'enabled_languages' => ['ps', 'en'], 'default_locale' => 'ps',
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', ['key' => 'language_en_enabled', 'value' => '1']);
        $this->actingAs($admin)->get(route('locale', 'en'))->assertRedirect();
        $this->assertSame('en', $admin->fresh()->locale);
    }

    public function test_partial_invoice_automatically_appears_as_liability_until_fully_paid(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = Customer::create(['customer_code' => 'CUS-00001', 'name' => 'Liability Customer', 'type' => 'regular', 'opening_balance' => 0, 'is_active' => true]);

        $this->actingAs($admin)->post(route('invoices.store'), [
            'invoice_date' => today()->toDateString(), 'customer_id' => $customer->id, 'oil_type' => 'Petrol',
            'quantity' => 10, 'unit_type' => 'liter', 'unit_price' => 100, 'discount' => 0,
            'initial_paid' => 250, 'payment_method' => 'bank',
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->actingAs($admin)->get(route('liabilities.index'))->assertOk()->assertSee($invoice->invoice_number)->assertSee('750.00');

        $this->actingAs($admin)->post(route('liabilities.payment.store', $customer), [
            'amount' => 750,
        ])->assertRedirect();

        $this->actingAs($admin)->get(route('liabilities.index'))->assertOk()->assertDontSee($invoice->invoice_number);
    }

    public function test_liabilities_group_two_partial_invoices_under_one_customer(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = Customer::create(['customer_code' => 'CUS-00003', 'name' => 'Tahir', 'type' => 'regular', 'opening_balance' => 500, 'is_active' => true]);

        foreach ([1, 2] as $number) {
            $invoice = Invoice::create([
                'invoice_number' => "INV-TEST-{$number}", 'invoice_date' => today(), 'customer_id' => $customer->id,
                'oil_type' => 'Petrol', 'quantity' => 1, 'unit_type' => 'liter', 'unit_price' => 50,
                'subtotal' => 50, 'discount' => 0, 'total_amount' => 50, 'paid_amount' => 30,
                'remaining_amount' => 20, 'payment_method' => 'credit', 'status' => 'partial', 'created_by' => $admin->id,
            ]);
            $payment = Payment::create([
                'payment_number' => "PAY-TEST-{$number}", 'payment_date' => today(), 'customer_id' => $customer->id,
                'invoice_id' => $invoice->id, 'amount' => 30, 'payment_method' => 'cash', 'received_by' => $admin->id,
            ]);
            PaymentAllocation::create(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'allocation_type' => 'invoice', 'amount' => 30]);
        }

        $response = $this->actingAs($admin)->get(route('liabilities.index'))->assertOk()->assertSee('540.00')->assertSee('INV-TEST-1')->assertSee('INV-TEST-2');
        $this->assertSame(1, substr_count($response->getContent(), '>Tahir</a>'));

        $paymentForm = $this->actingAs($admin)->get(route('liabilities.payment.create', $customer))
            ->assertOk()
            ->assertSee('540.00')
            ->assertDontSee('data-payment-preview', false)
            ->assertDontSee('name="payment_method"', false)
            ->assertDontSee('name="payment_date"', false);
        $this->assertMatchesRegularExpression('/id="liability-payment-amount"[^>]*value=""/', $paymentForm->getContent());

        $this->actingAs($admin)->post(route('liabilities.payment.store', $customer), ['amount' => 510])
            ->assertRedirect(route('liabilities.index'));

        $this->assertEquals(30, $customer->fresh()->balance);
        $this->assertDatabaseHas('payment_allocations', ['allocation_type' => 'opening_balance', 'amount' => 470]);
        $this->assertDatabaseHas('payment_allocations', ['invoice_id' => Invoice::where('invoice_number', 'INV-TEST-1')->value('id'), 'amount' => 20]);
        $this->assertDatabaseHas('payment_allocations', ['invoice_id' => Invoice::where('invoice_number', 'INV-TEST-2')->value('id'), 'amount' => 20]);
        $this->assertEquals(0, Invoice::where('invoice_number', 'INV-TEST-1')->value('remaining_amount'));
        $this->assertEquals(0, Invoice::where('invoice_number', 'INV-TEST-2')->value('remaining_amount'));
        $this->assertSame('paid', Invoice::where('invoice_number', 'INV-TEST-1')->value('status'));
        $this->assertSame('paid', Invoice::where('invoice_number', 'INV-TEST-2')->value('status'));
        $this->assertEquals(today()->toDateString(), Payment::latest('id')->value('payment_date')->toDateString());
        $this->actingAs($admin)->get(route('liabilities.index'))
            ->assertOk()
            ->assertSee('30.00')
            ->assertSee('INV-TEST-1')
            ->assertSee('INV-TEST-2')
            ->assertSee(__('app.paid'));

        $this->actingAs($admin)->post(route('liabilities.payment.store', $customer), ['amount' => 30])
            ->assertRedirect(route('liabilities.index'));

        $this->assertEquals(0, $customer->fresh()->balance);
        $this->assertSame('paid', Invoice::where('invoice_number', 'INV-TEST-1')->value('status'));
        $this->assertSame('paid', Invoice::where('invoice_number', 'INV-TEST-2')->value('status'));
        $this->actingAs($admin)->get(route('liabilities.index'))->assertOk()->assertDontSee('INV-TEST-1')->assertDontSee('INV-TEST-2');
        $this->actingAs($admin)->get(route('invoices.index'))->assertOk()->assertSee('INV-TEST-1')->assertSee('INV-TEST-2')->assertSee(__('app.paid'));
    }

    public function test_admin_can_manage_expense_categories(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post(route('expense-categories.store'), [
            'name_en' => 'Security', 'name_ps' => 'امنیت', 'name_fa' => 'امنیت', 'is_active' => 1,
        ])->assertRedirect(route('expense-categories.index'));

        $category = ExpenseCategory::where('name_en', 'Security')->firstOrFail();
        $this->actingAs($admin)->put(route('expense-categories.update', $category), [
            'name_en' => 'Site Security', 'name_ps' => 'د ساحې امنیت', 'name_fa' => 'امنیت ساحه', 'is_active' => 1,
        ])->assertRedirect(route('expense-categories.index'));
        $this->assertDatabaseHas('expense_categories', ['id' => $category->id, 'name_en' => 'Site Security']);

        $this->actingAs($admin)->delete(route('expense-categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseMissing('expense_categories', ['id' => $category->id]);
    }

    public function test_used_expense_category_cannot_be_deleted(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = ExpenseCategory::firstOrFail();

        Expense::create([
            'expense_number' => 'EXP-2026-00001',
            'expense_date' => today(),
            'expense_category_id' => $category->id,
            'amount' => 100,
            'payment_method' => 'cash',
            'recorded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('expense-categories.destroy', $category))
            ->assertRedirect()
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('expense_categories', ['id' => $category->id]);
    }

    public function test_authenticated_shell_and_crud_responses_are_ajax_ready(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->withHeader('HX-Request', 'true')->get(route('dashboard'))
            ->assertOk()
            ->assertSee('hx-boost="true"', false)
            ->assertSee('hx-target="#app-shell"', false)
            ->assertSee('id="app-shell"', false)
            ->assertSee('hx-history-elt', false);

        $this->followingRedirects()->actingAs($admin)->withHeader('HX-Request', 'true')->post(route('customers.store'), [
            'name' => 'Ajax Customer', 'phone' => '0799000000', 'type' => 'regular',
            'opening_balance' => 0, 'is_active' => 1,
        ])->assertOk()->assertSee('Ajax Customer')->assertSee('id="app-shell"', false);

        $this->assertDatabaseHas('customers', ['name' => 'Ajax Customer']);
    }

    public function test_modal_crud_stays_on_the_index_and_refreshes_in_place(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->withHeaders([
            'HX-Request' => 'true',
            'HX-Target' => 'crud-modal-content',
        ])->get(route('customers.create'))
            ->assertOk()
            ->assertSee('id="crud-fragment"', false)
            ->assertSee('hx-target="#crud-modal-content"', false);

        $response = $this->actingAs($admin)->withHeaders([
            'HX-Request' => 'true',
            'HX-Target' => 'crud-modal-content',
        ])->post(route('customers.store'), [
            'name' => 'Modal Customer', 'phone' => '0788000000', 'type' => 'regular',
            'opening_balance' => 0, 'is_active' => 1,
        ]);

        $response->assertNoContent()->assertHeader('HX-Trigger', 'crudSaved');
        $this->assertDatabaseHas('customers', ['name' => 'Modal Customer']);

        $this->actingAs($admin)->withHeaders([
            'HX-Request' => 'true',
            'HX-Target' => 'crud-modal-content',
        ])->post(route('customers.store'), [])
            ->assertRedirect()
            ->assertSessionHasErrors(['name', 'type']);
    }

    public function test_admin_pages_render_with_transaction_data(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = Customer::create(['customer_code' => 'CUS-00001', 'name' => 'Render Customer', 'phone' => '0700', 'type' => 'regular', 'opening_balance' => 0, 'is_active' => true]);
        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-00001', 'invoice_date' => today(), 'customer_id' => $customer->id,
            'oil_type' => 'Diesel', 'quantity' => 10, 'unit_type' => 'liter', 'unit_price' => 100,
            'subtotal' => 1000, 'discount' => 0, 'total_amount' => 1000, 'paid_amount' => 250,
            'remaining_amount' => 750, 'payment_method' => 'cash', 'status' => 'partial', 'created_by' => $admin->id,
        ]);
        $payment = Payment::create(['payment_number' => 'PAY-2026-00001', 'payment_date' => today(), 'customer_id' => $customer->id, 'invoice_id' => $invoice->id, 'amount' => 250, 'payment_method' => 'cash', 'received_by' => $admin->id]);
        PaymentAllocation::create(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'allocation_type' => 'invoice', 'amount' => 250]);
        Expense::create(['expense_number' => 'EXP-2026-00001', 'expense_date' => today(), 'expense_category_id' => ExpenseCategory::firstOrFail()->id, 'amount' => 50, 'payment_method' => 'cash', 'recorded_by' => $admin->id]);

        $routes = [
            route('dashboard'), route('customers.index'), route('customers.show', $customer), route('customers.statement', $customer),
            route('invoices.index'), route('invoices.show', $invoice), route('invoices.print', $invoice),
            route('expenses.index'), route('reports.index'),
            route('liabilities.index'), route('users.index'), route('settings.edit'), route('activity.index'), route('backups.index'),
            route('expense-categories.index'),
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get($route)->assertOk();
        }
    }
}
