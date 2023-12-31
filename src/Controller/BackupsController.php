<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Backups Controller
 *
 */
class BackupsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Backups->find();
        $backups = $this->paginate($query);

        $this->set(compact('backups'));
    }

    /**
     * View method
     *
     * @param string|null $id Backup id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $backup = $this->Backups->get($id, contain: []);
        $this->set(compact('backup'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $backup = $this->Backups->newEmptyEntity();
        if ($this->request->is('post')) {
            $backup = $this->Backups->patchEntity($backup, $this->request->getData());
            if ($this->Backups->save($backup)) {
                $this->Flash->success(__('The backup has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The backup could not be saved. Please, try again.'));
        }
        $this->set(compact('backup'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Backup id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $backup = $this->Backups->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $backup = $this->Backups->patchEntity($backup, $this->request->getData());
            if ($this->Backups->save($backup)) {
                $this->Flash->success(__('The backup has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The backup could not be saved. Please, try again.'));
        }
        $this->set(compact('backup'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Backup id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $backup = $this->Backups->get($id);
        if ($this->Backups->delete($backup)) {
            $this->Flash->success(__('The backup has been deleted.'));
        } else {
            $this->Flash->error(__('The backup could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
