<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\OrderService;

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
        $statusColumn = $columns[14];
        $columns = array_slice($columns, 0, count($columns) - 6);
        $columns[9] = $statusColumn;
        $orderStatuses = $this->Orders->OrderStatuses->find('list');
        $associatedDatas = [
            'customer_id' => $this->Orders->Customers->find('list'),
            'supplier_id' => $this->Orders->Suppliers->find('list'),
            'order_status_id' => $orderStatuses
        ];
        $this->set(compact('columns', 'associatedDatas', 'orderStatuses'));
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
            $orderService = new OrderService($this->Settings);
            $result = $orderService->createOrder($this->request->getData(), intval($typeId), $this->AuthenticatedUserid);
            if ($result) {
                $this->Flash->success(__('The order has been saved.'));
                return $this->redirect(['action' => 'index',intval($typeId)]);
            } else {
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
            }
        }
    
        $customers = $this->Orders->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Orders->Suppliers->find('list', limit: 200)->all();
        $products = $this->Orders->Products->find('list')->all();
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

    public function changeStatus()
    {
        $this->request->allowMethod(['post']); // Only allow POST requests
        $this->autoRender = false; // No view file needed

        $selectedOrders = $this->request->getData('selectedOrders');
        $statusId = (int) $this->request->getData('statusId');

        if (empty($selectedOrders) || empty($statusId)) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode([
                    'status' => 'error',
                    'message' => __('Invalid request. Please select orders and a status.')
                ]));
        }


        try {
            // Update order statuses in bulk

            if ($selectedOrders[0] == 'on') {
                $this->Orders->updateAll(
                    ['order_status_id' => $statusId], 
                    ['1 = 1']
                );
    
            }else {
                $this->Orders->updateAll(
                    ['order_status_id' => $statusId], // Fields to update
                    ['id IN' => $selectedOrders] // Condition: update only selected orders
                );
            }
            

            return $this->response->withType('application/json')
                ->withStringBody(json_encode([
                    'status' => 'success',
                    'message' => __('Order statuses updated successfully.')
                ]));
        } catch (\Exception $e) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode([
                    'status' => 'error',
                    'message' => __('An error occurred while updating order statuses.')
                ]));
        }
    }

}
