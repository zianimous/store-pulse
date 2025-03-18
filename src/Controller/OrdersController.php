<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Orders Controller
 *
 * @property \App\Model\Table\OrdersTable $Orders
 */
class OrdersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index($id = null)
    {
        $columns = $this->DataTableUtility->getTableColumns('Orders');
        unset($columns[3]);
        if ($id == 1) {
            unset($columns[1]);
        }elseif ($id == 2) {
            unset($columns[2]);
        }
        $columns = array_values($columns);
        $columns = array_slice($columns, 0, count($columns) - 4);
        $associatedDatas = [
            'customer_id' => $this->Orders->Customers->find('list'),
            'supplier_id' => $this->Orders->Suppliers->find('list')
        ];
        $this->set(compact('columns', 'associatedDatas'));
    }

    /**
     * View method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $order = $this->Orders->get($id, contain: ['ProductsOrders', 'ProductsOrders.Products']);
        $this->set(compact('order'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($typeId = null)
    {
        $order = $this->Orders->newEmptyEntity();
        if ($this->request->is('post')) {
            $newOrder = $this->Orders->newEmptyEntity();
            $sales = $this->getRequest()->getData('products');
            $customerId = $this->getRequest()->getData('customer_id');
            $supplierId = $this->getRequest()->getData('supplier_id');
            $newOrder->tax_id = $this->getRequest()->getData('tax_id');
            $taxRate = $this->Orders->Taxes->get($newOrder->tax_id)->rate;
            $discount = !empty($this->getRequest()->getData('total_discount')) ? floatval($this->getRequest()->getData('total_discount')) : 0;
            $amountPaid = !empty($this->getRequest()->getData('amount_paid')) ? floatval($this->getRequest()->getData('amount_paid')) : 0;
            $newOrder->order_type = $typeId;
            $newOrder->total_quantity = 0;
            $newOrder->total_ht = 0;
            foreach ($sales as $sale) {
                $newOrder->total_quantity += floatval($sale['quantity']);
                $newOrder->total_ht += floatval($sale['quantity']) * floatval($sale['price']);
            }
            $newOrder->total_discount = ($this->Settings['discount_calculation_method'] == 1) ? ($discount * $newOrder->total_ht) / 100 : $discount;
            $newOrder->order_date = date('Y-m-d');
            $newOrder->customer_id = !empty($customerId) ? $customerId : null;
            $newOrder->supplier_id = !empty($supplierId) ? $supplierId : null;
            $newOrder->total_ht = $newOrder->total_ht - $newOrder->total_discount;
            $newOrder->total_tva = $taxRate * $newOrder->total_ht / 100;
            $newOrder->total_ttc = $newOrder->total_ht + $newOrder->total_tva;
            $newOrder->remaining = $newOrder->total_ttc - $amountPaid;
            $result = $this->Orders->save($newOrder);
            if ($result) {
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
                        $product->quantity -= floatval($sale['quantity']);
                        $this->Orders->Products->save($product, ['userId' => $this->AuthenticatedUserid]);
                        $saved++;
                    }
                }
                if ($saved == count($sales)) {
                    $this->Flash->success(__('The order has been saved.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
            }
        }
        $customers = $this->Orders->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Orders->Suppliers->find('list', limit: 200)->all();
        $products = $this->Orders->Products->find('list', limit: 200)->all();
        $taxes = $this->Orders->Taxes->getTaxesList();
        $this->set(compact('order', 'customers', 'suppliers', 'products', 'taxes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $order = $this->Orders->get($id, contain: ['Products', 'ProductsOrders']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $order = $this->Orders->patchEntity($order, $this->request->getData());
            if ($this->request->getData('productsOrders')) {
                $productsOrders = $this->request->getData('productsOrders');
                foreach ($productsOrders as $oldId => $productsOrder) {
                    $oldProductOrder = $this->Orders->ProductsOrders->get($oldId);
                    $oldProductOrder->product_id = $productsOrder['name'];
                    $oldProductOrder->quantity = $productsOrder['quantity'];
                    $oldProductOrder->ht = $productsOrder['quantity'] * $productsOrder['price'];
                    $oldProductOrder->ttc = $productsOrder['quantity'] * $productsOrder['price'];
                    $oldProductOrder->pmp = $this->Orders->Products->getProductPmp($productsOrder['name']);
                    if ($productsOrder['oldProductId'] != $productsOrder['name']) {
                        $this->Orders->Products->updateProductQuantity($productsOrder['oldProductId'], $productsOrder['oldProductQuantity']);
                        $this->Orders->Products->updateProductQuantity($productsOrder['name'], null, $productsOrder['quantity']);
                    }elseif ($productsOrder['oldProductQuantity'] != $productsOrder['quantity']) {
                        $this->Orders->Products->updateProductQuantity($productsOrder['oldProductId'], $productsOrder['oldProductQuantity']);
                        $this->Orders->Products->updateProductQuantity($productsOrder['oldProductId'], null, $productsOrder['quantity']);
                    }
                    $this->Orders->ProductsOrders->save($oldProductOrder);
                }
            }
            if ($this->Orders->save($order, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The order has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
        }
        $customers = $this->Orders->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Orders->Suppliers->find('list', limit: 200)->all();
        $products = $this->Orders->Products->find('list')->all();
        $productsOrders = $this->Orders->ProductsOrders->find('all')->where(['order_id' => $id])->contain(['Products'])->toArray();
        $this->set(compact('order', 'customers', 'suppliers', 'products', 'productsOrders'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'get']);
        $order = $this->Orders->get($id);
        if ($this->Orders->delete($order)) {
            $this->Flash->success(__('The order has been deleted.'));
        } else {
            $this->Flash->error(__('The order could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxData()
    {
        $this->autoRender = false; // Disable view rendering
        
        // Get query parameters
        $filters = $this->request->getQuery();
        
        // Start the query
        $query = $this->Orders->find('all')->contain(['Customers', 'Suppliers']);
        
        // Apply filters dynamically
        if (isset($filters['customer']) && !empty($filters['customer'])) {
            $query->where(['Customers.name LIKE' => '%' . $filters['customer'] . '%']);
        }
        if (isset($filters['supplier']) && !empty($filters['supplier'])) {
            $query->where(['Suppliers.name LIKE' => '%' . $filters['supplier'] . '%']);
        }
        // if (!empty($filters['status'])) {
        //     $query->where(['Orders.status' => $filters['status']]);
        // }
        if (isset($filters['date1']) && !empty($filters['date1'])) {
            $query->where([
                'Orders.order_date >=' => $filters['date1']
            ]);
        }

        if (isset($filters['date2']) && !empty($filters['date2'])) {
            $query->where([
                'Orders.order_date <=' => $filters['date2']
            ]);
        }
    
        // Convert results to an array
        $data = $query->toArray();
    
        // Return JSON response
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data]));
        
        return $this->response;
    }
    

    public function ajaxDelete()
    {
        $this->autoRender = false;
        $selectedIds = $this->getRequest()->getData('selectedIds');
        $deleteCount = false;
        if ($selectedIds[0] == "on") {
            $deleteCount = $this->Orders->deleteAll([]);
            $this->Orders->ProductsOrders->deleteAll([]);
        }else {
            $deleteCount = $this->Orders->deleteAll(['Orders.id IN' => $selectedIds], false);
            $deleteCount = $this->Orders->ProductsOrders->deleteAll(['ProductsOrders.order_id IN' => $selectedIds], false);
        }
        $data = [
            "result" => !empty($deleteCount),
            "count" => intval($deleteCount),
        ];
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }

    /**
     * View method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function salesJournal()
    {
        $selectedDate = $this->getRequest()->getQuery('date');
        $where = [];
        if (!empty($selectedDate)) {
            $where['DATE(order_date)'] = $selectedDate;
        }
        $sales = $this->Orders->find('all')->where($where)->contain(['ProductsOrders', 'ProductsOrders.Products', 'ProductsOrders.Products.ProductBrands', 'ProductsOrders.Products.ProductCategories'])->toArray();
        $journal = [];
        foreach ($sales as $sale) {
            $journal[$sale->order_date->format('Y-m-d')][] = $sale; 
        }
        $this->set(compact('journal', 'selectedDate'));
    }
}
