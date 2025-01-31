<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductBrands Controller
 *
 * @property \App\Model\Table\ProductBrandsTable $ProductBrands
 */
class ProductBrandsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $columns = $this->DataTableUtility->getTableColumns('product_brands');
        $columns = array_slice($columns, 0, count($columns) - 2);
        $associatedDatas = [
        ];
        $this->set(compact('columns', 'associatedDatas'));
    }

    /**
     * View method
     *
     * @param string|null $id Product Brand id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productBrand = $this->ProductBrands->get($id, contain: []);
        $this->set(compact('productBrand'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productBrand = $this->ProductBrands->newEmptyEntity();
        if ($this->request->is('post')) {
            $productBrand = $this->ProductBrands->patchEntity($productBrand, $this->request->getData());
            if ($this->ProductBrands->save($productBrand, ['userId' => $this->AuthenticatedUserid])) {
                if ($this->request->is('ajax')) {
                    exit;
                }
                $this->Flash->success(__('The product brand has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product brand could not be saved. Please, try again.'));
        }
        $this->set(compact('productBrand'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product Brand id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productBrand = $this->ProductBrands->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productBrand = $this->ProductBrands->patchEntity($productBrand, $this->request->getData());
            if ($this->ProductBrands->save($productBrand, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The product brand has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product brand could not be saved. Please, try again.'));
        }
        $this->set(compact('productBrand'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product Brand id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productBrand = $this->ProductBrands->get($id);
        if ($this->ProductBrands->delete($productBrand)) {
            $this->Flash->success(__('The product brand has been deleted.'));
        } else {
            $this->Flash->error(__('The product brand could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxData()
    {
        $this->autoRender = false; // Disable the view rendering
        $data = $this->ProductBrands->find('all')->toArray();

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }
    
    public function ajaxAdd()
    {
        $this->viewBuilder()->setLayout('ajax');
        $productBrand = $this->ProductBrands->newEmptyEntity();
        if ($this->request->is('post')) {
            $productBrand = $this->ProductBrands->patchEntity($productBrand, $this->request->getData());
            if ($this->ProductBrands->save($productBrand)) {
                echo json_encode([
                    'result' => true
                ]);
                exit;
            }
            $this->Flash->error(__('The product brand could not be saved. Please, try again.'));
        }
        $this->set(compact('productBrand'));
        
    }


}
