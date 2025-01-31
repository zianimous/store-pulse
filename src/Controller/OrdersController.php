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
        if ($id == 1) {
            unset($columns[1]);
        }elseif ($id == 2) {
            unset($columns[2]);
        }
        $columns = array_values($columns);
        $columns = array_slice($columns, 0, count($columns) - 4);
        $associatedDatas = [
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
    public function add()
    {
        $order = $this->Orders->newEmptyEntity();
        if ($this->request->is('post')) {
            $order = $this->Orders->patchEntity($order, $this->request->getData());
            if ($this->Orders->save($order, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The order has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
        }
        $customers = $this->Orders->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Orders->Suppliers->find('list', limit: 200)->all();
        $products = $this->Orders->Products->find('list', limit: 200)->all();
        $this->set(compact('order', 'customers', 'suppliers', 'products'));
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
        $this->autoRender = false; // Disable the view rendering
        $data = $this->Orders->find('all')->toArray();

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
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
