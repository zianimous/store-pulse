<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * StoreSettings Controller
 *
 * @property \App\Model\Table\StoreSettingsTable $StoreSettings
 */
class StoreSettingsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->StoreSettings->find();
        $storeSettings = $this->paginate($query);

        $this->set(compact('storeSettings'));
    }

    /**
     * View method
     *
     * @param string|null $id Store Setting id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $storeSetting = $this->StoreSettings->get($id, contain: []);
        $this->set(compact('storeSetting'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $storeSetting = $this->StoreSettings->newEmptyEntity();
        if ($this->request->is('post')) {
            $storeSetting = $this->StoreSettings->patchEntity($storeSetting, $this->request->getData());
            if ($this->StoreSettings->save($storeSetting)) {
                $this->Flash->success(__('The store setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store setting could not be saved. Please, try again.'));
        }
        $this->set(compact('storeSetting'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Store Setting id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $storeSetting = $this->StoreSettings->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $storeSetting = $this->StoreSettings->patchEntity($storeSetting, $this->request->getData());
            if ($this->StoreSettings->save($storeSetting)) {
                $this->Flash->success(__('The store setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store setting could not be saved. Please, try again.'));
        }
        $this->set(compact('storeSetting'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Store Setting id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $storeSetting = $this->StoreSettings->get($id);
        if ($this->StoreSettings->delete($storeSetting)) {
            $this->Flash->success(__('The store setting has been deleted.'));
        } else {
            $this->Flash->error(__('The store setting could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
