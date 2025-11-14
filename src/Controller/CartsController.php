<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Utility\Text;
use Cake\Event\EventInterface;

/**
 * Carts Controller
 *
 * @property \App\Model\Table\CartsTable $Carts
 */
class CartsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->autoRender = false;
        // Load tables explicitly used below
        $this->Carts = $this->fetchTable('Carts');
        $this->CartItems = $this->fetchTable('CartItems');
        $this->Products = $this->fetchTable('Products');
        $this->Orders = $this->fetchTable('Orders');
        $this->ProductsOrders = $this->fetchTable('ProductsOrders');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Public cart operations for storefront
        $this->Authentication->addUnauthenticatedActions(['add', 'get', 'update', 'remove', 'checkout']);
    }

    /**
     * Resolve current cart by user or session for a given store.
     */
    protected function getOrCreateCart(int $storeId)
    {
        $userId = $this->Authentication->getIdentity()?->getIdentifier();
        $sessionId = $this->request->getSession()->id();

        $conditions = $userId
            ? ['user_id' => $userId, 'store_id' => $storeId]
            : ['session_id' => $sessionId, 'store_id' => $storeId];

        $cart = $this->Carts->find()->where($conditions)->first();
        if (!$cart) {
            $cart = $this->Carts->newEntity([
                'id' => \Cake\Utility\Text::uuid(),
                'user_id' => $userId,
                'store_id' => $storeId,
                'session_id' => $userId ? null : $sessionId,
            ]);
            $this->Carts->saveOrFail($cart);
        }
        return $cart;
    }

    public function add()
    {
        $this->request->allowMethod(['post', 'ajax']);

        $productId = $this->request->getData('product_id');
        $quantity  = (int)($this->request->getData('quantity') ?? 1);
        $storeId   = $this->request->getData('store_id');

        $cart = $this->getOrCreateCart((int)$storeId);

        // Get product price
        $product = $this->Products->get($productId);

        // Check if product already exists in cart
        $cartItem = $this->CartItems->find()
            ->where(['cart_id' => $cart->id, 'product_id' => $productId])
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
        } else {
            $cartItem = $this->CartItems->newEntity([
                'id' => \Cake\Utility\Text::uuid(),
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        $this->CartItems->saveOrFail($cartItem);

        $response = [
            'success' => true,
            'message' => $product->name . ' added to cart successfully!',
        ];

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode($response));
    }

    public function get()
    {
        $this->request->allowMethod(['get', 'ajax']);
        $storeId = (int)$this->request->getQuery('store_id');
        if (!$storeId) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Missing store_id']));
        }
        $cart = $this->getOrCreateCart($storeId);
        $items = $this->CartItems->find()
            ->where(['cart_id' => $cart->id])
            ->contain(['Products'])
            ->toArray();
        $total = 0; $count = 0;
        $lines = [];
        foreach ($items as $i) {
            $line = [
                'id' => $i->id,
                'product_id' => $i->product_id,
                'name' => $i->product->name,
                'price' => (float)$i->price,
                'quantity' => (int)$i->quantity,
                'subtotal' => (float)$i->price * (int)$i->quantity
            ];
            $count += (int)$i->quantity;
            $total += $line['subtotal'];
            $lines[] = $line;
        }
        return $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'success' => true,
                'items' => $lines,
                'count' => $count,
                'total' => $total
            ]));
    }

    public function update()
    {
        $this->request->allowMethod(['post', 'ajax']);
        $itemId = $this->request->getData('item_id');
        $quantity = max(0, (int)$this->request->getData('quantity'));
        $item = $this->CartItems->get($itemId, contain: ['Carts']);
        // Ensure item belongs to current user/session
        $storeId = (int)$item->cart->store_id;
        $cart = $this->getOrCreateCart($storeId);
        if ($item->cart_id !== $cart->id) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Forbidden']));
        }
        if ($quantity === 0) {
            $this->CartItems->delete($item);
        } else {
            $item->quantity = $quantity;
            $this->CartItems->save($item);
        }
        return $this->response->withType('application/json')
            ->withStringBody(json_encode(['success' => true]));
    }

    public function remove()
    {
        $this->request->allowMethod(['post', 'ajax']);
        $itemId = $this->request->getData('item_id');
        $item = $this->CartItems->get($itemId, contain: ['Carts']);
        $storeId = (int)$item->cart->store_id;
        $cart = $this->getOrCreateCart($storeId);
        if ($item->cart_id !== $cart->id) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Forbidden']));
        }
        $this->CartItems->delete($item);
        return $this->response->withType('application/json')
            ->withStringBody(json_encode(['success' => true]));
    }

    /**
     * Checkout: creates an Order from current cart and decrements stock.
     * Accepts optional customer_email and customer_id.
     */
    public function checkout()
    {
        $this->request->allowMethod(['post', 'ajax']);
        $storeId = (int)$this->request->getData('store_id');
        if (!$storeId) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Missing store_id']));
        }
        $cart = $this->getOrCreateCart($storeId);
        $items = $this->CartItems->find()
            ->where(['cart_id' => $cart->id])
            ->contain(['Products'])
            ->toArray();
        if (empty($items)) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Cart is empty']));
        }
        $customerId = $this->request->getData('customer_id') ?: null;
        $discount = (float)($this->request->getData('discount') ?? 0);

        // Compute totals
        $totalQuantity = 0; $totalPrice = 0.0;
        foreach ($items as $i) {
            $totalQuantity += (int)$i->quantity;
            $totalPrice += (float)$i->price * (int)$i->quantity;
        }
        $order = $this->Orders->newEmptyEntity();
        $order->order_date = date('Y-m-d');
        $order->customer_id = $customerId ?: null;
        $order->total_quantity = $totalQuantity;
        $order->total_discount = $discount;
        $order->total_tva = 0;
        $order->total_ht = $totalPrice;
        $order->total_ttc = $totalPrice - $discount;
        $order->remaining = 0;
        $savedOrder = $this->Orders->save($order);
        if (!$savedOrder) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => false, 'error' => 'Failed to create order']));
        }
        $savedItems = 0;
        foreach ($items as $i) {
            $po = $this->ProductsOrders->newEmptyEntity();
            $po->order_id = $savedOrder->id;
            $po->product_id = $i->product_id;
            $po->quantity = (float)$i->quantity;
            $po->pmp = (float)(!empty($i->product->pmp) ? $i->product->pmp : $i->product->last_buy_price);
            $po->unit_price = (float)$i->price;
            $po->tva = 0;
            $po->ht = (float)$i->price * (float)$i->quantity;
            $po->ttc = $po->ht;
            if ($this->ProductsOrders->save($po)) {
                // decrement stock
                $i->product->quantity -= (float)$i->quantity;
                $this->Products->save($i->product);
                $savedItems++;
            }
        }
        // Clear cart on success
        if ($savedItems === count($items)) {
            $this->CartItems->deleteAll(['cart_id' => $cart->id]);
        }
        return $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'success' => true,
                'order_id' => $savedOrder->id
            ]));
    }
}
