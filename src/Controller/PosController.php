<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\OrdersTable;
use App\Model\Table\ProductBrandsTable;
use App\Model\Table\ProductCategoriesTable;
use App\Model\Table\ProductsOrdersTable;
use App\Model\Table\ProductsTable;

/**
 * Pos Controller
 * @property ProductCategoriesTable $ProductCategories
 * @property ProductBrandsTable $ProductBrands
 * @property ProductsTable $Products
 * @property OrdersTable $Orders
 * @property ProductsOrdersTable $ProductsOrders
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
        $this->ProductCategories = $this->fetchTable('ProductCategories');
        $this->ProductBrands = $this->fetchTable('ProductBrands');
        $this->Products = $this->fetchTable('Products');
        $this->viewBuilder()->setLayout('pos');
        $categories = $this->ProductCategories->find('list', limit: 200)->all();
        $brands = $this->ProductBrands->find('list', limit: 200)->all();
        $products = $this->Products->find('all', limit: 20)->toArray();
        $productsList = $this->Products->getProductsListWithBrandsAndModelAndCatgories();
        $this->set(compact('brands', 'categories', 'products', 'productsList'));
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
        $this->Orders = $this->fetchTable('Orders');
        $this->ProductsOrders = $this->fetchTable('ProductsOrders');
        $this->Products = $this->fetchTable('Products');
        $newOrder = $this->Orders->newEmptyEntity();
        $sales = $this->getRequest()->getData();
        $totalQuantity = 0;
        $totalPrice = 0;
        foreach ($sales['selectedProducts'] as $sale) {
            $totalQuantity += floatval($sale['quantity']);
            $totalPrice += floatval($sale['quantity']) * floatval($sale['price']);
        }
        $newOrder->order_date = date('Y-m-d');
        $newOrder->total_quantity = $totalQuantity;
        $newOrder->total_tva = $newOrder->total_discount = 0;
        $newOrder->total_ht = $newOrder->total_ttc = $totalPrice;
        $savingResult = [
            'passed' => false
        ];
        $result = $this->Orders->save($newOrder);
        if ($result) {
            $saved = 0;
            foreach ($sales['selectedProducts'] as $sale) {
                $newOrderProduct = $this->ProductsOrders->newEmptyEntity();
                $product = $this->Products->get($sale['productId']);
                $newOrderProduct->order_id = $result->id;
                $newOrderProduct->product_id = $sale['productId'];
                $newOrderProduct->quantity = floatval($sale['quantity']);
                $newOrderProduct->pmp = floatval(!empty($product->pmp) ? $product->pmp : $product->last_buy_price);
                $newOrderProduct->unit_price = floatval($sale['price']);
                $newOrderProduct->tva = 0;
                $newOrderProduct->ht = floatval($sale['price']) * floatval($sale['quantity']);
                $newOrderProduct->ttc = floatval($sale['price']) * floatval($sale['quantity']);
                if ($this->ProductsOrders->save($newOrderProduct)) {
                    $product->quantity -= floatval($sale['quantity']);
                    $this->Products->save($product);
                    $saved ++;
                }
            }
            if ($saved == count($sales['selectedProducts'])) {
                $savingResult = [
                    'passed' => true,
                    'orderId' => $result->id,
                ];
            }
        }
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $savingResult])); // Return data as JSON
        return $this->response;
    }

}
