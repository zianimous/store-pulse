<?php

declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;

/**
 * Stores Controller
 *
 * @property \App\Model\Table\StoresTable $Stores
 */
class StoresController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Stores->find()
            ->contain(['Users']);
        $stores = $this->paginate($query);

        $this->set(compact('stores'));
    }

    /**
     * View method
     *
     * @param string|null $id Store id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $store = $this->Stores->get($id, contain: ['Users', 'Addresses', 'Contacts', 'Customers', 'Orders', 'ProductBrands', 'ProductCategories', 'ProductModels', 'Products', 'ProductsOrders', 'Suppliers', 'Taxes']);
        $this->set(compact('store'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $store = $this->Stores->newEmptyEntity();
        if ($this->request->is('post')) {
            $store = $this->Stores->patchEntity($store, $this->request->getData());
            if ($this->Stores->save($store)) {
                $this->Flash->success(__('The store has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store could not be saved. Please, try again.'));
        }
        $users = $this->Stores->Users->find('list', limit: 200)->all();
        $this->set(compact('store', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Store id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $store = $this->Stores->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $store = $this->Stores->patchEntity($store, $this->request->getData());
            if ($this->Stores->save($store)) {
                $this->Flash->success(__('The store has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store could not be saved. Please, try again.'));
        }
        $users = $this->Stores->Users->find('list', limit: 200)->all();
        $this->set(compact('store', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Store id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $store = $this->Stores->get($id);
        if ($this->Stores->delete($store)) {
            $this->Flash->success(__('The store has been deleted.'));
        } else {
            $this->Flash->error(__('The store could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function createFirst()
    {
        // $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('store-creation');

        if ($this->request->is('post')) {
            $selectedType = $this->request->getData('type');
            if (!in_array($selectedType, ['in_app', 'ecommerce'])) {
                $this->Flash->error('Invalid store type selected.');
                return $this->redirect($this->request->getRequestTarget());
            }

            return $this->redirect([
                'action' => 'createWithType',
                '?' => ['type' => $selectedType]
            ]);
        }
    }


    public function createWithType()
    {
        // $this->Authorization->skipAuthorization(); // Uncomment if needed for access control.
        $this->viewBuilder()->setLayout('store-creation');
    
        // Get the 'type' query parameter
        $type = $this->request->getQuery('type');
        
        // Check if the type is valid, otherwise redirect
        if (!in_array($type, ['in_app', 'ecommerce'])) {
            return $this->redirect(['action' => 'createFirst']);
        }
    
        // Create an empty store entity to hold the form data
        $store = $this->Stores->newEmptyEntity();
    
        // Handle form submission
        if ($this->request->is('post')) {
            $data = $this->request->getData(); // Get the form data
            $data['user_id'] = $this->AuthenticatedUserid;// Add user ID
            $data['type'] = $type; // Set the store type based on the URL parameter
    
            // Handle specific fields based on the type
            if ($type === 'in_app') {
                // Handle fields specific to 'in_app' store type
                unset($data['slug']); // If it's an 'in_app' store, the slug is not needed.
            } elseif ($type === 'ecommerce') {
                // Handle fields specific to 'ecommerce' store type
                // (e.g., ensure the 'slug' is provided for 'ecommerce' stores)
                if (empty($data['slug'])) {
                    $this->Flash->error('Slug is required for ecommerce stores.');
                    return $this->redirect($this->referer()); // Redirect back to the form
                }
            }
    
            // Patch the data into the store entity (this will automatically validate the fields)
            $store = $this->Stores->patchEntity($store, $data);
    
            // Try to save the store to the database
            $storeIsSaved = $this->Stores->save($store);
            if ($storeIsSaved) {
                // Store saved successfully, show a success message and redirect
                $this->Flash->success('Store created successfully!');
                $this->request->getSession()->write('store_id', $storeIsSaved->id);
                return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
            }
    
            // If saving fails, show an error message
            $this->Flash->error('Unable to create store. Please try again.');
        }
    
        // Pass necessary data to the view
        $this->set(compact('store', 'type'));
    }


    public function switchStore($storeId)
    {
        $user = $this->Authentication->getIdentity();
    
        $store = $this->Stores->find()
            ->where([
                'id' => $storeId,
                'user_id' => $user->get('id'),
            ])
            ->firstOrFail();
    
        $this->request->getSession()->write('store_id', $store->id);
        $this->Flash->success(__('You are now managing store: {0}', $store->name));
    
        return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
    }
    

    public function choseStore()
    {
        $this->viewBuilder()->setLayout('store-creation');

        $user = $this->Authentication->getIdentity();
        $stores = $this->Stores->find()
            ->where(['user_id' => $user->get('id')])
            ->all();

        $this->set(compact('stores'));
    }

    public function publicView()
    {
        $this->viewBuilder()->setLayout('public-view');
        
        $store = $this->Stores->find()
            ->where(['slug' => 'SeddiCrocks'])
            ->contain([
                'Products' => function ($q) {
                    return $q->where(['Products.status' => 'active']); // Only active products
                }, 
                'Collections', 
                'ProductCategories'
            ])
            ->first();

        if (!$store) {
            throw new NotFoundException(__('Store not found'));
        }

        if ($store->type !== 'ecommerce') {
            throw new ForbiddenException(__('This store is not public.'));
        }

        // Paginate products for initial load
        $initialLimit = 20;
        $totalProducts = count($store->products);
        $initialProducts = array_slice($store->products, 0, $initialLimit);

        $this->set(compact('store', 'initialProducts', 'totalProducts', 'initialLimit'));
    }
    




    
}
