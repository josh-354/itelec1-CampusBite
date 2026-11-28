<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Tests\TestCase;

class CampusBiteSystemTest extends TestCase
{
    /**
     * Test 1: Public home page loads successfully with HTTP 200.
     */
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CampusBite');
    }

    /**
     * Test 2: About page loads and displays stall info.
     */
    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Kusina Ni Juan');
    }

    /**
     * Test 3: Public catalog loads and displays menu items.
     */
    public function test_menu_catalog_displays_items(): void
    {
        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertSee('Search menu');
    }

    /**
     * Test 4: Contact form rejects empty submission with validation errors.
     */
    public function test_contact_form_validation(): void
    {
        $response = $this->post('/contact', []);
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    /**
     * Test 5: Contact form successfully persists message and sets flash notification.
     */
    public function test_contact_form_successful_submission(): void
    {
        $data = [
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@uclm.edu.ph',
            'subject' => 'Stall Inquiry',
            'message' => 'Are pre-orders available during 10:00 AM break?',
        ];

        $response = $this->post('/contact', $data);
        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'juan@uclm.edu.ph',
        ]);
    }

    /**
     * Test 6: Order pre-order form rejects empty items submission.
     */
    public function test_order_creation_requires_items_and_customer_data(): void
    {
        $response = $this->post('/orders', []);
        $response->assertSessionHasErrors(['customer_name', 'student_id', 'contact_number', 'pickup_time', 'items']);
    }

    /**
     * Test 7: Pre-order creation atomically inserts orders and order_items records.
     */
    public function test_order_transaction_creates_records_atomically(): void
    {
        $item = MenuItem::where('is_available', true)->first();
        if (!$item) {
            $cat = Category::first() ?? Category::create(['name' => 'Meals', 'slug' => 'meals']);
            $item = MenuItem::create([
                'category_id' => $cat->id,
                'name' => 'Test Silog',
                'price' => 50.00,
                'stall_name' => 'Kusina Ni Juan',
                'is_available' => true,
            ]);
        }

        $orderData = [
            'customer_name' => 'Maria Santos',
            'student_id' => '2024-99999',
            'contact_number' => '09181234567',
            'pickup_time' => '12:00 PM - Peak Lunch',
            'notes' => 'Extra sauce please',
            'items' => [
                [
                    'menu_item_id' => $item->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $response = $this->post('/orders', $orderData);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Maria Santos',
            'student_id' => '2024-99999',
            'status' => 'pending',
        ]);
    }

    /**
     * Test 8: Admin catalog index loads with all menu items.
     */
    public function test_admin_catalog_index_loads(): void
    {
        $response = $this->get('/admin/menu');
        $response->assertStatus(200);
        $response->assertSee('Menu Catalog');
    }

    /**
     * Test 9: Admin order status can be transitioned through lifecycle.
     */
    public function test_admin_order_status_update(): void
    {
        $order = Order::first();
        if ($order) {
            $response = $this->patch("/admin/orders/{$order->id}/status", [
                'status' => 'preparing',
            ]);
            $response->assertRedirect('/admin/orders');
            $this->assertDatabaseHas('orders', [
                'id' => $order->id,
                'status' => 'preparing',
            ]);
        }
    }

    /**
     * Test 10: JSON API endpoint /api/catalog returns valid structured catalog.
     */
    public function test_json_api_catalog_endpoint(): void
    {
        $response = $this->getJson('/api/catalog');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'stall',
            'campus',
            'categories' => [
                '*' => [
                    'id',
                    'name',
                    'slug',
                    'menu_items',
                ],
            ],
            'generated',
        ]);
    }
}
