<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\ORM\TableRegistry;

/**
 * Barcodes Controller
 *
 * @property \App\Model\Table\BarcodesTable $Barcodes
 */
class BarcodesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Barcodes->find()
            ->contain(['Products']);
        $barcodes = $this->paginate($query);

        $this->set(compact('barcodes'));
    }

    /**
     * View method
     *
     * @param string|null $id Barcode id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $barcode = $this->Barcodes->get($id, contain: ['Products']);
        $this->set(compact('barcode'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $barcode = $this->Barcodes->newEmptyEntity();
        if ($this->request->is('post')) {
            $barcode = $this->Barcodes->patchEntity($barcode, $this->request->getData());
            if ($this->Barcodes->save($barcode)) {
                $this->Flash->success(__('The barcode has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The barcode could not be saved. Please, try again.'));
        }
        $products = $this->Barcodes->Products->find('list', limit: 200)->all();
        $this->set(compact('barcode', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Barcode id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $barcode = $this->Barcodes->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $barcode = $this->Barcodes->patchEntity($barcode, $this->request->getData());
            if ($this->Barcodes->save($barcode)) {
                $this->Flash->success(__('The barcode has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The barcode could not be saved. Please, try again.'));
        }
        $products = $this->Barcodes->Products->find('list', limit: 200)->all();
        $this->set(compact('barcode', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Barcode id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $barcode = $this->Barcodes->get($id);
        if ($this->Barcodes->delete($barcode)) {
            $this->Flash->success(__('The barcode has been deleted.'));
        } else {
            $this->Flash->error(__('The barcode could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

        public function importJson()
    {
        $this->autoRender = false;
        $barcodesFile = WWW_ROOT . 'json/barcodes.json';
            if (!file_exists($barcodesFile)) {
                throw new NotFoundException(__('barcodes file not found.'));
            }
        $barcodesData = json_decode(file_get_contents($barcodesFile), true);

        $productsTable = TableRegistry::getTableLocator()->get('Products');
        $barcodesTable = TableRegistry::getTableLocator()->get('Barcodes');
        $results = [
            'success' => 0,
            'errors' => 0,
            'error_details' => []
        ];


        foreach ($barcodesData as $barcodeData) {
            // Find product by original ID or EAN
            $product = null;
            if (isset($barcodeData['product_id'])) {
                $product = $productsTable->find()
                    ->where(['product_id_before_import' => $barcodeData['product_id']])
                    ->first();
            }
            
            // if (!$product && isset($barcodeData['ean_13'])) {
            //     $product = $existingProducts[$barcodeData['ean_13']] ?? null;
            // }

            if (!$product) {
                $results['errors']++;
                $results['error_details'][] = [
                    'barcode' => $barcodeData['barcode'] ?? null,
                    'error' => 'Product not found'
                ];
                continue;
            }

            $barcode = $this->Barcodes->newEntity([
                'product_id' => $product->id,
                'barcode_value' => $barcodeData['barcode'],
                'is_primary' => $barcodeData['is_primary'] ?? false
            ]);

            if ($this->Barcodes->save($barcode)) {
                $results['success']++;
            } else {
                $results['errors']++;
                $results['error_details'][] = [
                    'barcode' => $barcodeData['barcode'],
                    'errors' => $barcode->getErrors()
                ];
            }
        }

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'success' => true,
                'results' => $results
            ]));
        return $this->response;
    }
}
