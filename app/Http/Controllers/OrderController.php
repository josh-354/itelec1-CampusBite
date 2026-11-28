<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Show the pre-order creation form.
     */
    public function create(Request $request)
    {
        $menuItems = MenuItem::with('category')->where('is_available', true)->get();
        $selectedItemId = $request->query('item_id');

        // Check if session has a recently placed order reference
        $lastReference = session('last_order_reference');

        return view('pages.orders.create', compact('menuItems', 'selectedItemId', 'lastReference'));
    }

    /**
     * Store a new pre-order using a safe DB::transaction() across orders & order_items.
     */
    public function store(Request $request)
    {
        // Filter out items where quantity is 0 or missing before validation
        $allItems = $request->input('items', []);
        $filteredItems = array_filter($allItems, function ($item) {
            return isset($item['quantity']) && (int) $item['quantity'] > 0;
        });
        // Re-index to a simple sequential array for the validator
        $filteredItems = array_values($filteredItems);

        // Merge filtered items back into request data for validation
        $data = array_merge($request->all(), ['items' => $filteredItems]);

        $validator = Validator::make($data, [
            'customer_name' => 'required|string|min:2|max:100',
            'student_id' => 'required|string|min:4|max:50',
            'contact_number' => 'required|string|min:7|max:20',
            'pickup_time' => 'required|string',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:50',
        ], [
            'customer_name.required' => 'Please provide your full student/customer name.',
            'student_id.required' => 'Student ID number is required (e.g. 2023-12345).',
            'contact_number.required' => 'Please enter a contact phone number for SMS update.',
            'pickup_time.required' => 'Please select your target pickup time slot.',
            'items.required' => 'You must select at least one meal to order.',
            'items.min' => 'You must select at least one meal to order.',
            'items.*.quantity.min' => 'Item quantity must be at least 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('orders.create')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        try {
            // DB::transaction ensures atomicity: if anything fails, all changes rollback
            $order = DB::transaction(function () use ($validated) {
                // Generate unique reference number: CB-YYYYMMDD-XXXX
                $refNumber = 'CB-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                // 1. Create Order master record
                $order = Order::create([
                    'reference_number' => $refNumber,
                    'customer_name' => $validated['customer_name'],
                    'student_id' => $validated['student_id'],
                    'contact_number' => $validated['contact_number'],
                    'pickup_time' => $validated['pickup_time'],
                    'notes' => $validated['notes'] ?? null,
                    'total_amount' => 0, // will calculate from items
                    'status' => 'pending',
                ]);

                $totalAmount = 0;

                // 2. Insert line items into order_items table
                foreach ($validated['items'] as $itemData) {
                    $menuItem = MenuItem::findOrFail($itemData['menu_item_id']);
                    $quantity = (int) $itemData['quantity'];
                    $subtotal = $menuItem->price * $quantity;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_item_id' => $menuItem->id,
                        'item_name' => $menuItem->name,
                        'quantity' => $quantity,
                        'unit_price' => $menuItem->price,
                        'subtotal' => $subtotal,
                    ]);

                    $totalAmount += $subtotal;
                }

                // Update final total amount
                $order->update(['total_amount' => $totalAmount]);

                return $order;
            });

            // Requirement R7: Session usage
            // 1. Remembered reference number in session
            session(['last_order_reference' => $order->reference_number]);
            // 2. Remember customer name for future visits
            session(['saved_customer_name' => $order->customer_name]);

            // Flash message after saving
            return redirect()->route('orders.show', $order->reference_number)
                ->with('success', "Order placed successfully! Your pickup reference is {$order->reference_number}.");

        } catch (\Exception $e) {
            return redirect()->route('orders.create')
                ->with('error', 'Failed to place order due to a system error. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show the order status and related order_items.
     */
    public function show(string $reference)
    {
        $order = Order::with(['items.menuItem.category'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('pages.orders.status', compact('order'));
    }

    /**
     * Public order status lookup page.
     */
    public function track(Request $request)
    {
        $reference = trim($request->query('reference', ''));
        $order = null;

        if (!empty($reference)) {
            $order = Order::with(['items.menuItem.category'])
                ->where('reference_number', $reference)
                ->first();

            if (!$order) {
                session()->flash('error', "No order found with reference '{$reference}'. Please verify the reference code.");
            }
        }

        return view('pages.orders.track', compact('order', 'reference'));
    }
}
