<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;

class SupportMessagesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // Note: final allowance is applied in beforeFilter to avoid being cleared by AppController
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Allow public submission endpoint without auth (AppController clears by default)
        $this->Authentication->addUnauthenticatedActions(['addPublic']);
    }

    // Public endpoint to submit a support message for a store
    public function addPublic()
    {
        $this->request->allowMethod(['post']);
        $this->autoRender = false;

        $data = $this->request->getData();
        $storeId = (int)($data['store_id'] ?? 0);
        if ($storeId <= 0) {
            return $this->response->withType('json')->withStringBody(json_encode(['success' => false, 'error' => 'Invalid store']));
        }

        // Verify store is public if needed; otherwise accept
        $store = $this->fetchTable('Stores')->find()->where(['id' => $storeId])->first();
        if (!$store) {
            return $this->response->withType('json')->withStringBody(json_encode(['success' => false, 'error' => 'Store not found']));
        }

        $supportMessages = $this->fetchTable('SupportMessages');
        $message = $supportMessages->newEmptyEntity();
        $message = $supportMessages->patchEntity($message, [
            'store_id' => $storeId,
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'] ?? '',
            'status' => 'new',
            'is_read' => 0,
        ]);

        if ($supportMessages->save($message)) {
            return $this->response->withType('json')->withStringBody(json_encode(['success' => true]));
        }

        return $this->response->withType('json')->withStringBody(json_encode([
            'success' => false,
            'errors' => $message->getErrors()
        ]));
    }

    // Owner view: list messages for current store
    public function index()
    {
        if (!$this->SelectedStoreId) {
            throw new ForbiddenException(__('No store selected.'));
        }
        $query = $this->fetchTable('SupportMessages')->find()
            ->where(['store_id' => $this->SelectedStoreId])
            ->orderDesc('created');
        $messages = $this->paginate($query);
        $this->set(compact('messages'));
    }

    public function view($id)
    {
        $message = $this->fetchTable('SupportMessages')->get($id, contain: ['Stores']);
        if ($message->store_id !== $this->SelectedStoreId) {
            throw new ForbiddenException(__('Not allowed.'));
        }
        // mark as read
        if (!$message->is_read) {
            $message->is_read = 1;
            $this->fetchTable('SupportMessages')->save($message);
        }
        $this->set(compact('message'));
    }
}

