<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\OrdersTable;
use App\Model\Table\ProductBrandsTable;
use App\Model\Table\ProductCategoriesTable;
use App\Model\Table\ProductsOrdersTable;
use App\Model\Table\ProductsTable;
use App\Model\Table\CustomersTable;
use Cake\Core\Configure;
use Cake\Routing\Router;
use Cake\View\View;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

/**
 * Pos Controller
 * @property ProductCategoriesTable $ProductCategories
 * @property ProductBrandsTable $ProductBrands
 * @property ProductsTable $Products
 * @property OrdersTable $Orders
 * @property ProductsOrdersTable $ProductsOrders
 * @property CustomersTable $Customers
 *
 */
class PosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $productCategoriesTable = $this->fetchTable('ProductCategories');
        $productBrandsTable = $this->fetchTable('ProductBrands');
        $productsTable = $this->fetchTable('Products');
        $customersTable = $this->fetchTable('Customers');
        $this->viewBuilder()->setLayout('pos');
        $categories = $productCategoriesTable->find('list', limit: 200)->all();
        $brands = $productBrandsTable->find('list', limit: 200)->all();
        $products = $productsTable->find('all', limit: 20)->toArray();
        $customers = $customersTable->find('list', limit: 200)->toArray();
        $productsList = $productsTable->getProductsListWithBrandsAndModelAndCatgories();
        $this->set(compact('brands', 'categories', 'products', 'productsList', 'customers'));
    }

    /**
     * View method
     *
     * @param string|null $id Po id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $po = $this->Pos->get($id, contain: []);
        $this->set(compact('po'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $po = $this->Pos->newEmptyEntity();
        if ($this->request->is('post')) {
            $po = $this->Pos->patchEntity($po, $this->request->getData());
            if ($this->Pos->save($po)) {
                $this->Flash->success(__('The po has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The po could not be saved. Please, try again.'));
        }
        $this->set(compact('po'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Po id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $po = $this->Pos->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $po = $this->Pos->patchEntity($po, $this->request->getData());
            if ($this->Pos->save($po)) {
                $this->Flash->success(__('The po has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The po could not be saved. Please, try again.'));
        }
        $this->set(compact('po'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Po id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $po = $this->Pos->get($id);
        if ($this->Pos->delete($po)) {
            $this->Flash->success(__('The po has been deleted.'));
        } else {
            $this->Flash->error(__('The po could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function processSaleAjax()
    {
        $this->autoRender = false;
        $ordersTable = $this->fetchTable('Orders');
        $productsOrdersTable = $this->fetchTable('ProductsOrders');
        $productsTable = $this->fetchTable('Products');
        $newOrder = $ordersTable->newEmptyEntity();
        $sales = $this->getRequest()->getData('selectedProducts');
        $customerId = $this->getRequest()->getData('customerId');
        $remaining = $this->getRequest()->getData('remaining');
        $discount = $this->getRequest()->getData('discount');
        $totalQuantity = 0;
        $totalPrice = 0;
        foreach ($sales as $sale) {
            $totalQuantity += floatval($sale['quantity']);
            $totalPrice += floatval($sale['quantity']) * floatval($sale['price']);
        }
        $newOrder->order_date = date('Y-m-d');
        $newOrder->customer_id = ($customerId) ? $customerId : null;
        $newOrder->total_quantity = $totalQuantity;
        $newOrder->total_tva = $newOrder->total_discount = 0;
        $newOrder->total_discount = (floatval($discount)) ?? 0;
        $newOrder->total_ht = $newOrder->total_ttc = $totalPrice;
        $newOrder->remaining = $remaining;
        $savingResult = [
            'passed' => false
        ];
        $result = $ordersTable->save($newOrder);
        if ($result) {
            $saved = 0;
            foreach ($sales as $sale) {
                $newOrderProduct = $productsOrdersTable->newEmptyEntity();
                $product = $productsTable->get($sale['productId']);
                $newOrderProduct->order_id = $result->id;
                $newOrderProduct->product_id = $sale['productId'];
                $newOrderProduct->quantity = floatval($sale['quantity']);
                $newOrderProduct->pmp = floatval(!empty($product->pmp) ? $product->pmp : $product->last_buy_price);
                $newOrderProduct->unit_price = floatval($sale['price']);
                $newOrderProduct->tva = 0;
                $newOrderProduct->ht = floatval($sale['price']) * floatval($sale['quantity']);
                $newOrderProduct->ttc = floatval($sale['price']) * floatval($sale['quantity']);
                if ($productsOrdersTable->save($newOrderProduct)) {
                    $product->quantity -= floatval($sale['quantity']);
                    $productsTable->save($product);
                    $saved++;
                }
            }
            if ($saved == count($sales)) {
                $savingResult = [
                    'passed' => true,
                    'orderId' => $result->id,
                    'receiptUrl' => Router::url(['controller' => 'Pos', 'action' => 'printReceipt', $result->id], true)
                ];
            }
        }
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $savingResult]));
        return $this->response;
    }


    public function printReceipt($orderId)
    {
        $this->viewBuilder()->disableAutoLayout();
        $this->autoRender = false;
        $ordersTable = $this->fetchTable('Orders');

        $order = $ordersTable->get($orderId, [
            'contain' => ['ProductsOrders', 'ProductsOrders.Products', 'Customers']
        ]);

        $html = $this->createReceiptHtml($order);

        $mpdf = new Mpdf();

        $mpdf->WriteHTML($html);

        return $this->response
            ->withType('application/pdf')
            ->withHeader('Content-Disposition', 'inline; filename="receipt_' . $orderId . '.pdf"')
            ->withStringBody($mpdf->Output('', 'S'));
    }


    private function createReceiptHtml($order)
    {
        $companyName = Configure::read('AppSettings.companyName');
        $currency = Configure::read('AppSettings.currency');
        $customerName = (!empty($order->customer) && !empty($order->customer->name)) ? $order->customer->name : '';
        $html = '
        <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                    padding: 0;
                    color: #333;
                }
                .container {
                    width: 100%;
                    max-width: 800px;
                    margin: 0 auto;
                    padding: 20px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    background-color: #f9f9f9;
                }
                h1 {
                    font-size: 24px;
                    margin-bottom: 20px;
                    color: #444;
                    text-align: center;
                }
                .order-details {
                    margin-bottom: 20px;
                }
                .order-details p {
                    margin: 5px 0;
                }
                .items table {
                    width: 100%;
                    border-collapse: collapse;
                }
                .items th, .items td {
                    padding: 12px 8px;
                    border-bottom: 1px solid #ddd;
                    text-align: left;
                }
                .items th {
                    background-color: #f2f2f2;
                    font-weight: bold;
                    color: #444;
                }
                .items td {
                    color: #333;
                }
                .items td:last-child {
                    text-align: right;
                }
                .total {
                    font-size: 18px;
                    font-weight: bold;
                    text-align: right;
                    margin-top: 20px;
                    padding-top: 10px;
                    border-top: 2px solid #ddd;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>' . htmlspecialchars($companyName) . '</h1>
                <h1>'. __("Receipt") .'</h1>
                <div class="order-details">
                    <p>ID: ' . htmlspecialchars("$order->id") . '</p>';
                    $html .= !empty($customerName) ? '<p>'. __("Client") .': ' . htmlspecialchars("$customerName") . '</p>' : '';
                    $html .='
                    <p>'. __("Date") .': ' . htmlspecialchars(date('Y-m-d')) . '</p>
                </div>
                <div class="items">
                    <table>
                        <thead>
                            <tr>
                                <th>' . __("Product") . '</th>
                                <th>' . __("Quantity") . '</th>
                                <th>' . __("Total Price") . '</th>
                            </tr>
                        </thead>
                        <tbody>';
        
        foreach ($order->products_orders as $item) {
            $html .= '
                            <tr>
                                <td>' . htmlspecialchars($item->product->name) . '</td>
                                <td>' . htmlspecialchars("$item->quantity") . '</td>
                                <td>' . number_format($item->ttc, 2) . '</td>
                            </tr>';
        }
    
        $html .= '
                        </tbody>
                    </table>
                </div>
                <div class="total">
                    <p>'. __("Total TTC") . ': ' . number_format(intval($order->total_ttc), 2) . " " . $currency . '</p>';
        $html .= !empty($order->total_discount) ? '<p>'. __("Total Discount") . ':' . htmlspecialchars("$order->total_discount") . '</p>' : '';
        $html .= !empty($order->remaining) ? '<p>'. __("Remaining Balance") . ':' . htmlspecialchars("$order->remaining") . '</p>' : '';
        $html .= '</div>
            </div>
        </body>
        </html>';
    
        return $html;
    }
    
}
