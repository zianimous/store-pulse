<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductModels Controller
 *
 * @property \App\Model\Table\ProductModelsTable $ProductModels
 */
class ProductModelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $columns = $this->DataTableUtility->getTableColumns('product_models');
        $columns = array_slice($columns, 0, count($columns) - 2);
        $associatedDatas = [
            'brand_id' => $this->ProductModels->ProductBrands->find('list'),
        ];
        $this->set(compact('columns', 'associatedDatas'));
    }

    /**
     * View method
     *
     * @param string|null $id Product Model id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productModel = $this->ProductModels->get($id, contain: []);
        $this->set(compact('productModel'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productModel = $this->ProductModels->newEmptyEntity();
        $brands = $this->ProductModels->ProductBrands->find('list');
        $categories = $this->ProductModels->ProductCategories->find('list');
        if ($this->request->is('post')) {
            $productModel = $this->ProductModels->patchEntity($productModel, $this->request->getData());
            if ($this->ProductModels->save($productModel, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The product model has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product model could not be saved. Please, try again.'));
        }
        $this->set(compact('productModel', 'brands', 'categories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product Model id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productModel = $this->ProductModels->get($id, contain: []);
        $brands = $this->ProductModels->ProductBrands->find('list');
        $categories = $this->ProductModels->ProductCategories->find('list');
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productModel = $this->ProductModels->patchEntity($productModel, $this->request->getData());
            if ($this->ProductModels->save($productModel, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The product model has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product model could not be saved. Please, try again.'));
        }
        $this->set(compact('productModel', 'brands', 'categories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product Model id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productModel = $this->ProductModels->get($id);
        if ($this->ProductModels->delete($productModel)) {
            $this->Flash->success(__('The product model has been deleted.'));
        } else {
            $this->Flash->error(__('The product model could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxData()
    {
        $this->autoRender = false; // Disable the view rendering
        $data = $this->ProductModels->find('all')->toArray();

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }
    
    public function getBrandAndCategoryIdAjax()
    {
        $this->autoRender = false;
        $modelId = $this->getRequest()->getData('modelId');
        $info = $this->ProductModels->getModelBrandIdAndCategoryId($modelId);
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $info])); // Return data as JSON
        return $this->response;
    }


}
