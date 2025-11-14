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
        $columns = $this->DataTableUtility->getTableColumns('stores');
        $columns = array_slice($columns, 0, count($columns) - 2);
        $associatedDatas = [
        ];
        $this->set(compact('columns', 'associatedDatas'));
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
        // Pre-fill theme settings into request for the form on initial load
        if (!$this->request->is(['patch', 'post', 'put'])) {
            $storeSettingsTable = $this->fetchTable('StoreSettings');
            $existing = $storeSettingsTable->find()
                ->where(['store_id' => $store->id])
                ->first();
            if ($existing) {
                $this->request = $this->request->withData('store_settings', [
                    'theme' => $existing->theme ?? null,
                    'theme_primary_color' => $existing->theme_primary_color ?? null,
                    'theme_secondary_color' => $existing->theme_secondary_color ?? null,
                    'theme_background_color' => $existing->theme_background_color ?? null,
                    'theme_text_color' => $existing->theme_text_color ?? null,
                    'theme_button_color' => $existing->theme_button_color ?? null,
                ]);
            }
        }
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $store = $this->Stores->patchEntity($store, $data);
            if ($this->Stores->save($store)) {
                // Upsert store theme settings
                $theme = $data['store_settings'] ?? [];
                if (!empty($theme) && is_array($theme)) {
                    $storeSettingsTable = $this->fetchTable('StoreSettings');
                    $settings = $storeSettingsTable->find()->where(['store_id' => $store->id])->first();
                    if (!$settings) {
                        $settings = $storeSettingsTable->newEmptyEntity();
                        $settings->store_id = $store->id;
                    }
                    foreach (['theme','theme_primary_color','theme_secondary_color','theme_background_color','theme_text_color','theme_button_color'] as $field) {
                        if (array_key_exists($field, $theme)) {
                            $settings->set($field, $theme[$field] ?: null);
                        }
                    }
                    $storeSettingsTable->save($settings);
                }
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
                // Save optional theme settings for this store
                $theme = $data['store_settings'] ?? [];
                if (!empty($theme) && is_array($theme)) {
                    $storeSettingsTable = $this->fetchTable('StoreSettings');
                    $settings = $storeSettingsTable->newEmptyEntity();
                    $settings->store_id = $storeIsSaved->id;
                    foreach (['theme','theme_primary_color','theme_secondary_color','theme_background_color','theme_text_color','theme_button_color'] as $field) {
                        if (array_key_exists($field, $theme)) {
                            $settings->set($field, $theme[$field] ?: null);
                        }
                    }
                    $storeSettingsTable->save($settings);
                }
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

    public function publicView($storeId = null)
    {
        $this->viewBuilder()->setLayout('public-view');
        $where = empty($storeId) ? ['slug' => $this->CurrentStore->slug] : ['id' => $storeId];
        
        $store = $this->Stores->find()
            ->where($where)
            ->contain([
                'Products' => function ($q) {
                    return $q->where(['Products.out_of_stock' => '0']); // Only active products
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

        // Load theme settings for this store
        $storeSettingsTable = $this->fetchTable('StoreSettings');
        $storeTheme = $storeSettingsTable->find()
            ->where(['store_id' => $store->id])
            ->select([
                'theme',
                'theme_primary_color',
                'theme_secondary_color',
                'theme_background_color',
                'theme_text_color',
                'theme_button_color',
            ])
            ->first();

        // Paginate products for initial load
        $initialLimit = 20;
        $totalProducts = count($store->products);
        $initialProducts = array_slice($store->products, 0, $initialLimit);

        $this->set(compact('store', 'initialProducts', 'totalProducts', 'initialLimit', 'storeTheme'));
    }

    public function loadMoreProducts()
    {
        $this->request->allowMethod(['ajax', 'post']);
        $this->viewBuilder()->setOption('serialize', true);

        $store = $this->Stores->find()
            ->where(['slug' => 'SeddiCrocks'])
            ->contain(['Products'])
            ->first();

        if (!$store) {
            throw new NotFoundException(__('Store not found'));
        }

        $offset = $this->request->getData('offset', 0);
        $limit = $this->request->getData('limit', 20);
        $products = array_slice($store->products, $offset, $limit);

        $html = '';
        foreach ($products as $product) {
            $html .= $this->renderViewElement('product_item', ['product' => $product]);
        }

        return $this->response->withType('json')->withStringBody(json_encode([
            'success' => true,
            'html' => $html,
            'count' => count($products)
        ]));
    }
    
        public function ajaxData()
    {
        $this->autoRender = false; // Disable the view rendering
        $data = $this->Stores->find('all')->where(['user_id' => $this->AuthenticatedUserid ])->toArray();
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }




    
}
