<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CollectionProducts Controller
 *
 * @property \App\Model\Table\CollectionProductsTable $CollectionProducts
 */
class CollectionProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CollectionProducts->find()
            ->contain(['Collections', 'Products']);
        $collectionProducts = $this->paginate($query);

        $this->set(compact('collectionProducts'));
    }

    public function addToCollection()
    {
        $this->autoRender = false; 
        $this->request->allowMethod(['post']);
    
        $data = $this->request->getData();
    
        $selectedProducts = json_decode($data['selectedProducts'], true);
        $collectionIds = json_decode($data['collectionIds'], true);
    
        if (empty($selectedProducts) || empty($collectionIds)) {
            $this->response = $this->response->withStatus(400);
            $this->set([
                'success' => false,
                'message' => 'Missing products or collections',
                '_serialize' => ['success', 'message']
            ]);
            return;
        }
    
        $newEntries = [];
        foreach ($collectionIds as $collectionId) {
            foreach ($selectedProducts as $product) {
                $newEntries[] = $this->CollectionProducts->newEntity([
                    'collection_id' => $collectionId,
                    'product_id' => $product['id'],
                ]);
            }
        }
    
        $result = $this->CollectionProducts->saveMany($newEntries);
        if ($result) {
            $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $result])); // Return data as JSON
            return $this->response;
        } else {
            $this->response = $this->response->withStatus(500);
            return $this->response;
        }
    }
    

    /**
     * View method
     *
     * @param string|null $id Collection Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $collectionProduct = $this->CollectionProducts->get($id, contain: ['Collections', 'Products']);
        $this->set(compact('collectionProduct'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $collectionProduct = $this->CollectionProducts->newEmptyEntity();
        if ($this->request->is('post')) {
            $collectionProduct = $this->CollectionProducts->patchEntity($collectionProduct, $this->request->getData());
            if ($this->CollectionProducts->save($collectionProduct)) {
                $this->Flash->success(__('The collection product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The collection product could not be saved. Please, try again.'));
        }
        $collections = $this->CollectionProducts->Collections->find('list', limit: 200)->all();
        $products = $this->CollectionProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('collectionProduct', 'collections', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Collection Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $collectionProduct = $this->CollectionProducts->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $collectionProduct = $this->CollectionProducts->patchEntity($collectionProduct, $this->request->getData());
            if ($this->CollectionProducts->save($collectionProduct)) {
                $this->Flash->success(__('The collection product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The collection product could not be saved. Please, try again.'));
        }
        $collections = $this->CollectionProducts->Collections->find('list', limit: 200)->all();
        $products = $this->CollectionProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('collectionProduct', 'collections', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Collection Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $collectionProduct = $this->CollectionProducts->get($id);
        if ($this->CollectionProducts->delete($collectionProduct)) {
            $this->Flash->success(__('The collection product has been deleted.'));
        } else {
            $this->Flash->error(__('The collection product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
