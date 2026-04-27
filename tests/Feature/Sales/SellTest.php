<?php

namespace Tests\Feature\Sales;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

use App\User;
use App\Business;
use App\Product;
use App\Variation;
use App\Transaction;
use App\TransactionPayment;
use App\BusinessLocation;
use App\Contact;

class SellTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $business;
    protected $location;
    protected $customer;

    protected function setUp(): void
    {
        parent::setUp();

        // إنشاء business ضروري قبل user
        $this->business = Business::create([
            'name' => 'Test Business',
            'currency_id' => 1,
            'start_date' => now(),
            'owner_id' => 1
        ]);

        // user مرتبط بـ business
        $this->user = User::create([
            'username' => 'asma',
            'password' => bcrypt('password'),
            'business_id' => $this->business->id,
            'status' => 'active',
            'allow_login' => 1
        ]);

        $this->location = BusinessLocation::create([
            'business_id' => $this->business->id,
            'name' => 'Main Store'
        ]);

        $this->customer = Contact::create([
            'business_id' => $this->business->id,
            'type' => 'customer',
            'name' => 'Client 1'
        ]);
    }

    /** @test */
    public function it_can_create_a_successful_sale_with_single_product()
    {
        $product = $this->createProductWithStock(100);

        $data = [
            'contact_id' => $this->customer->id,
            'transaction_date' => now()->toDateTimeString(),
            'location_id' => $this->location->id,
            'products' => [
                [
                    'product_id' => $product->id,
                    'variation_id' => $product->variation->id,
                    'quantity' => 5,
                    'unit_price' => 100,
                    'unit_price_inc_tax' => 110,
                ]
            ]
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/sell', $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('transactions', [
            'business_id' => $this->business->id,
            'type' => 'sell'
        ]);
    }

    /** @test */
    public function it_fails_when_stock_is_insufficient()
    {
        $product = $this->createProductWithStock(2);

        $data = [
            'contact_id' => $this->customer->id,
            'transaction_date' => now()->toDateTimeString(),
            'location_id' => $this->location->id,
            'products' => [
                [
                    'product_id' => $product->id,
                    'variation_id' => $product->variation->id,
                    'quantity' => 10,
                    'unit_price' => 100,
                    'unit_price_inc_tax' => 110,
                ]
            ]
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/sell', $data);

        $response->assertStatus(422);
    }

    /** @test */
    public function it_can_create_sale_with_payment()
    {
        $product = $this->createProductWithStock(50);

        $data = [
            'contact_id' => $this->customer->id,
            'transaction_date' => now()->toDateTimeString(),
            'location_id' => $this->location->id,
            'products' => [
                [
                    'product_id' => $product->id,
                    'variation_id' => $product->variation->id,
                    'quantity' => 2,
                    'unit_price' => 100,
                    'unit_price_inc_tax' => 110,
                ]
            ],
            'payments' => [
                [
                    'amount' => 220,
                    'method' => 'cash',
                    'paid_on' => now()
                ]
            ]
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/sell', $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('transaction_payments', [
            'amount' => 220,
            'method' => 'cash'
        ]);
    }

    // =========================
    // Helpers
    // =========================

    protected function createProductWithStock($qty)
    {
        $product = Product::create([
            'business_id' => $this->business->id,
            'name' => 'Product Test',
            'type' => 'single',
            'enable_stock' => 1
        ]);

        $variation = Variation::create([
            'product_id' => $product->id,
            'name' => 'Default',
            'qty_available' => $qty
        ]);

        
        $product->variation = $variation;

        return $product;
    }
}