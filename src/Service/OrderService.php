<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Table\OrdersTable;
use Cake\ORM\TableRegistry;
use Cake\Datasource\Exception\RecordNotFoundException;

class OrderService
{
    protected OrdersTable $Orders;
    protected $Settings;

    public function __construct(array $settings)
    {
        $this->Orders = TableRegistry::getTableLocator()->get('Orders');
        $this->Settings = $settings;
    }

    public function createOrder(array $data, ?int $typeId, int $authenticatedUserId)
    {
        $newOrder = $this->Orders->newEmptyEntity();
        $sales = $data['products'];
        $customerId = $data['customer_id'] ?? null;
        $supplierId = $data['supplier_id'] ?? null;
        $taxId = $data['tax_id'] ?? null;
        $taxRate = 0;
        
        if ($taxId) {
            try {
                $taxRate = $this->Orders->Taxes->get($taxId)->rate;
            } catch (RecordNotFoundException $e) {
                return false;
            }
        }

        $discount = !empty($data['total_discount']) ? floatval($data['total_discount']) : 0;
        $amountPaid = !empty($data['amount_paid']) ? floatval($data['amount_paid']) : 0;

        $newOrder->order_type = $typeId;
        $newOrder->total_quantity = 0;
        $newOrder->total_ht = 0;

        foreach ($sales as $sale) {
            $newOrder->total_quantity += floatval($sale['quantity']);
            $newOrder->total_ht += floatval($sale['quantity']) * floatval($sale['price']);
        }

        $newOrder->total_discount = ($this->Settings['discount_calculation_method'] == 1) ? 
                                    ($discount * $newOrder->total_ht) / 100 : 
                                    $discount;

        $newOrder->order_date = date('Y-m-d');
        $newOrder->customer_id = $customerId;
        $newOrder->supplier_id = $supplierId;
        $newOrder->total_ht -= $newOrder->total_discount;
        $newOrder->total_tva = ($taxRate * $newOrder->total_ht) / 100;
        $newOrder->total_ttc = $newOrder->total_ht + $newOrder->total_tva;
        $newOrder->remaining = $newOrder->total_ttc - $amountPaid;

        $result = $this->Orders->save($newOrder);
        if (!$result) {
            return false;
        }

        $saved = 0;
        foreach ($sales as $sale) {
            $newOrderProduct = $this->Orders->ProductsOrders->newEmptyEntity();
            $product = $this->Orders->Products->get($sale['id']);

            $newOrderProduct->order_id = $result->id;
            $newOrderProduct->product_id = $sale['id'];
            $newOrderProduct->quantity = floatval($sale['quantity']);
            $newOrderProduct->pmp = floatval(!empty($product->pmp) ? $product->pmp : $product->last_buy_price);
            $newOrderProduct->unit_price = floatval($sale['price']);
            $newOrderProduct->tva = 0;
            $newOrderProduct->ht = floatval($sale['price']) * floatval($sale['quantity']);
            $newOrderProduct->ttc = floatval($sale['price']) * floatval($sale['quantity']);

            if ($this->Orders->ProductsOrders->save($newOrderProduct)) {
                if ($typeId == 2) {
                    // Deduct stock (for customers)
                    $product->quantity -= floatval($sale['quantity']);
                } else if ($typeId == 1) {
                    // Add stock (for suppliers)
                    $product->quantity += floatval($sale['quantity']);
                }
                $this->Orders->Products->save($product, ['userId' => $authenticatedUserId]);
                $saved++;
            }
        }

        return $saved === count($sales) ? $result : false;
    }
}
