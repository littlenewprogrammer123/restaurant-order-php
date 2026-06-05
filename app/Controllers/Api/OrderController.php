<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;

class OrderController extends ResourceController
{
    protected $format = 'json';

    /**
     * GET /api/orders
     * Optional: ?order_id=X to filter single order
     */
    public function index()
    {
        // Rate limiting
        $throttler = \Config\Services::throttler();
        if ($throttler->check(md5($this->request->getIPAddress()), 60, MINUTE) === false) {
            return $this->response->setStatusCode(429)
                ->setJSON(['status' => 'error', 'message' => 'Too many requests. Please try again later.']);
        }

        try {
            $orderId = $this->request->getGet('order_id');

            if ($orderId !== null) {
                if (!is_numeric($orderId) || (int)$orderId != $orderId || (int)$orderId <= 0) {
                    return $this->response->setStatusCode(400)
                        ->setJSON(['status' => 'error', 'message' => 'Invalid order_id. Must be a positive integer.']);
                }
                $orderId = (int) $orderId;
                return $this->getOrderResponse($orderId);
            }

            return $this->getOrderResponse(null);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Internal server error.']);
        }
    }

    /**
     * GET /api/orders/{id}
     */
    public function show($id = null)
    {
        $throttler = \Config\Services::throttler();
        if ($throttler->check(md5($this->request->getIPAddress()), 60, MINUTE) === false) {
            return $this->response->setStatusCode(429)
                ->setJSON(['status' => 'error', 'message' => 'Too many requests. Please try again later.']);
        }

        try {
            if (!is_numeric($id) || (int)$id != $id || (int)$id <= 0) {
                return $this->response->setStatusCode(400)
                    ->setJSON(['status' => 'error', 'message' => 'Invalid order ID. Must be a positive integer.']);
            }

            $id = (int) $id;
            return $this->getOrderResponse($id);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Internal server error.']);
        }
    }

    /**
     * Build order response with optimized queries
     */
    private function getOrderResponse(?int $orderId)
    {
        $cache = \Config\Services::cache();
        $cacheKey = $orderId ? "order_{$orderId}" : 'orders_all';
        
        $cached = $cache->get($cacheKey);
        if ($cached !== null) {
            return $this->response->setStatusCode(200)->setJSON($cached);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('orders');

        // Get orders
        if ($orderId) {
            $builder->where('orders.id', $orderId);
        }
        $orders = $builder->get()->getResultArray();

        if (empty($orders)) {
            if ($orderId) {
                return $this->response->setStatusCode(404)
                    ->setJSON(['status' => 'error', 'message' => 'Order not found.']);
            }
            return $this->response->setStatusCode(200)
                ->setJSON(['status' => 'success', 'data' => []]);
        }

        $orderIds = array_column($orders, 'id');

        // Single optimized JOIN query for order items with menu details
        $itemsBuilder = $db->table('order_items')
            ->select('order_items.id as order_item_id, order_items.order_id, order_items.item_id, menu_items.name as item_name, categories.name as category, menus.name as menu, order_items.size, order_items.price as unit_price, order_items.qty, order_items.total as line_total')
            ->join('menu_items', 'menu_items.id = order_items.item_id')
            ->join('categories', 'categories.id = menu_items.category_id')
            ->join('menus', 'menus.id = menu_items.menu_id')
            ->whereIn('order_items.order_id', $orderIds);
        $allItems = $itemsBuilder->get()->getResultArray();

        // Get all payments for these orders
        $paymentsBuilder = $db->table('payments')
            ->whereIn('order_id', $orderIds);
        $allPayments = $paymentsBuilder->get()->getResultArray();

        // Group items and payments by order_id
        $itemsByOrder = [];
        foreach ($allItems as $item) {
            $itemsByOrder[$item['order_id']][] = $item;
        }

        $paymentsByOrder = [];
        foreach ($allPayments as $payment) {
            $paymentsByOrder[$payment['order_id']][] = $payment;
        }

        // Build response
        $data = [];
        foreach ($orders as $order) {
            $oid = $order['id'];
            $items = $itemsByOrder[$oid] ?? [];
            $payments = $paymentsByOrder[$oid] ?? [];

            // Calculate order_total from items
            $orderTotal = 0;
            $formattedItems = [];
            foreach ($items as $item) {
                $orderTotal += (float) $item['line_total'];
                $formattedItems[] = [
                    'order_item_id' => (int) $item['order_item_id'],
                    'item_id' => (int) $item['item_id'],
                    'item_name' => $item['item_name'],
                    'category' => $item['category'],
                    'menu' => $item['menu'],
                    'size' => $item['size'],
                    'unit_price' => (float) $item['unit_price'],
                    'qty' => (int) $item['qty'],
                    'line_total' => (float) $item['line_total'],
                ];
            }

            // Calculate total_paid (exclude Refunded)
            $totalPaid = 0;
            $amountDue = 0;
            $formattedPayments = [];
            foreach ($payments as $payment) {
                if ($payment['payment_status'] !== 'Refunded') {
                    $totalPaid += (float) $payment['total_paid'];
                }
                $amountDue = (float) $payment['amount_due']; // same for all payment records of an order
                $formattedPayments[] = [
                    'payment_id' => (int) $payment['id'],
                    'payment_date' => $payment['payment_date'],
                    'amount_due' => (float) $payment['amount_due'],
                    'tips' => (float) $payment['tips'],
                    'discount' => (float) $payment['discount'],
                    'total_paid' => (float) $payment['total_paid'],
                    'payment_type' => $payment['payment_type'],
                    'payment_status' => $payment['payment_status'],
                ];
            }

            // balance_due = amount_due - total_paid
            $balanceDue = $amountDue - $totalPaid;

            $data[] = [
                'order_id' => (int) $oid,
                'order_date' => $order['order_date'],
                'order_status' => $order['status'],
                'items' => $formattedItems,
                'order_total' => round($orderTotal, 2),
                'payments' => $formattedPayments,
                'total_paid' => round($totalPaid, 2),
                'balance_due' => round($balanceDue, 2),
            ];
        }

        $response = ['status' => 'success', 'data' => $data];
        
        // Cache for 60 seconds
        $cache->save($cacheKey, $response, 60);

        return $this->response->setStatusCode(200)->setJSON($response);
    }
}
