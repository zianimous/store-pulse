<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $columns = $this->DataTableUtility->getTableColumns('users');
        unset($columns[2]);
        $columns = array_values($columns);
        $columns = array_slice($columns, 0, count($columns) - 2);

        $associatedDatas = [
            'role_id' => $this->Users->UserRoles->find('list'),
        ];
        $this->set(compact('columns', 'associatedDatas'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $roles = $this->Users->UserRoles->find('list');
        $this->set(compact('user', 'roles'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function ajaxData()
    {
        $this->autoRender = false; // Disable the view rendering
        $data = $this->Users->find('all')->toArray();

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

    public function login()
    {
        $this->viewBuilder()->setLayout('login');
        $this->request->allowMethod(['get', 'post']);
        
        $result = $this->Authentication->getResult();
    
        if ($result && $result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $redirect = ['controller' => 'Dashboard', 'action' => 'index']; // Default
    
            if ($user->get('role_id') === 2) {
                $stores = $this->fetchTable('Stores')->find()->where(['user_id' => $user->get('id')])->toArray();
                if (!$stores) {
                    $redirect = ['controller' => 'Stores', 'action' => 'createFirst'];
                } elseif (count($stores) == 1) {
                    $this->request->getSession()->write('store_id', $stores[0]->id);
                    $redirect = $this->request->getQuery('redirect', [
                        'controller' => 'Dashboard',
                        'action' => 'index',
                    ]);
                } else {
                    $redirect = $this->request->getQuery('redirect', [
                        'controller' => 'Stores',
                        'action' => 'ChoseStore',
                    ]);
                }
            }
    
            return $this->redirect($redirect); // ✅ Here $redirect is a URL (array or string), not a Response
        }
    
        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }
    

    public function logout()
    {
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result && $result->isValid()) {
            $this->Authentication->logout();
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
    }

    public function register()
    {
        $this->viewBuilder()->setLayout('login');
        $user = $this->Users->newEmptyEntity();
        $roles = $this->Users->UserRoles->find('list');

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            $user->role_id = 2;
            if ($this->Users->save($user)) {
                $this->Flash->success('You have been registered!');
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error('Unable to register user.');
        }

        $this->set(compact('user', 'roles'));
    }

}
