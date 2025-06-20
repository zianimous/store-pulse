<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Client;
use Cake\Http\Exception\InternalErrorException;
use Cake\Log\Log;

/**
 * Addresses Controller
 *
 * @property \App\Model\Table\AddressesTable $Addresses
 */
class AddressesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Addresses->find()
            ->contain(['Customers', 'Suppliers']);
        $addresses = $this->paginate($query);

        $this->set(compact('addresses'));
    }

    /**
     * View method
     *
     * @param string|null $id Address id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $address = $this->Addresses->get($id, contain: ['Customers', 'Suppliers']);
        $this->set(compact('address'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $address = $this->Addresses->newEmptyEntity();
        if ($this->request->is('post')) {
            $address = $this->Addresses->patchEntity($address, $this->request->getData());
            if ($this->Addresses->save($address)) {
                $this->Flash->success(__('The address has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The address could not be saved. Please, try again.'));
        }
        $customers = $this->Addresses->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Addresses->Suppliers->find('list', limit: 200)->all();
        $this->set(compact('address', 'customers', 'suppliers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Address id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $address = $this->Addresses->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $address = $this->Addresses->patchEntity($address, $this->request->getData());
            if ($this->Addresses->save($address)) {
                $this->Flash->success(__('The address has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The address could not be saved. Please, try again.'));
        }
        $customers = $this->Addresses->Customers->find('list', limit: 200)->all();
        $suppliers = $this->Addresses->Suppliers->find('list', limit: 200)->all();
        $this->set(compact('address', 'customers', 'suppliers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Address id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $address = $this->Addresses->get($id);
        if ($this->Addresses->delete($address)) {
            $this->Flash->success(__('The address has been deleted.'));
        } else {
            $this->Flash->error(__('The address could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function getCityState($countryCode = null)
    {
        $this->autoRender = false; // No view rendering
    
        if (!$countryCode) {
            throw new InternalErrorException("Country code is required.");
        }
    
        $http = new Client();
        $response = $http->get("https://restcountries.com/v3.1/alpha/{$countryCode}");
    
        // Log the response body for debugging
        Log::write('debug', 'API Response: ' . json_encode($response->getJson()));
    
        if ($response->getStatusCode() !== 200) {
            throw new InternalErrorException("Failed to fetch data. Status code: " . $response->getStatusCode());
        }
    
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode($response->getJson())); // Make sure it's valid JSON
    }
    


}
