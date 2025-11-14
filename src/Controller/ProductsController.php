<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\ORM\TableRegistry;
use Mpdf\Mpdf;

/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $columns = $this->DataTableUtility->getTableColumns('Products');
        $columns = array_slice($columns, 0, -2);
        unset($columns[2]);
        unset($columns[3]);
        unset($columns[4]);
        unset($columns[5]);
        unset($columns[6]);
        unset($columns[7]);
        unset($columns[8]);
        unset($columns[12]);
        unset($columns[13]);
        unset($columns[14]);
        $columns = array_values($columns);
        $columns = array_slice($columns, 0, count($columns) - 2);
        $associatedDatas = [
            'brand_id' => $this->Products->ProductBrands->find('list')->where(['store_id' => $this->SelectedStoreId ]),
            'category_id' => $this->Products->ProductCategories->find('list')->where(['store_id' => $this->SelectedStoreId ]),
            'model_id' => $this->Products->ProductModels->find('list')->where(['store_id' => $this->SelectedStoreId ]),
        ];
        $this->set(compact('columns', 'associatedDatas'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $product = $this->Products->get($id, contain: ['Suppliers', 'Orders']);
        $this->set(compact('product'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $product = $this->Products->newEmptyEntity();
        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $suppliers = $this->Products->Suppliers->find('list', limit: 200)->all();
        $categories = $this->Products->ProductCategories->find('list', limit: 200)->all();
        $brands = $this->Products->ProductBrands->find('list', limit: 200)->all();
        $models = $this->Products->ProductModels->getModelNameWithBrandAndCategory();
        $this->set(compact('product', 'suppliers', 'categories', 'brands', 'models'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $product = $this->Products->get($id, contain: ['Orders']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if (!empty($this->request->getData('new_buy_price'))) {
                $oldPmp = !empty($product->pmp) ? $product->pmp : $product->last_buy_price;
                $newQuantity = floatval($this->request->getData('new_quantity'));
                $newBP = floatval($this->request->getData('new_buy_price'));
                $product->pmp = (($product->quantity * $oldPmp ) + ($newQuantity * $newBP)) / ($product->quantity + $newQuantity);
                $product->last_buy_pice =  $newBP;
            }
            if (!empty($this->request->getData('new_quantity'))) {
                $newQuantity = floatval($this->request->getData('new_quantity'));
                $product->quantity += $newQuantity;
            }
            if ($this->Products->save($product, ['userId' => $this->AuthenticatedUserid])) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $suppliers = $this->Products->Suppliers->find('list', limit: 200)->all();
        $categories = $this->Products->ProductCategories->find('list', limit: 200)->all();
        $brands = $this->Products->ProductBrands->find('list', limit: 200)->all();
        $models = $this->Products->ProductModels->getModelNameWithBrandAndCategory();
        $this->set(compact('product', 'suppliers', 'categories', 'brands', 'models'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function ajaxData()
    {
        $this->autoRender = false; // Disable view rendering
        
        // Get query parameters
        $filters = $this->request->getQuery();
    
        // Start the query
        $query = $this->Products->find('all')->where(['Products.store_id' => $this->SelectedStoreId ])->contain(['ProductModels', 'ProductCategories', 'ProductBrands']);
    
        // Apply filters dynamically
        if (!empty($filters['category'])) {
            $query->where(['LOWER(ProductCategories.category_name) LIKE' => '%' . strtolower($filters['category']) . '%']);
        }
        if (!empty($filters['model'])) {
            $query->where(['LOWER(ProductModels.model_name) LIKE' => '%' . strtolower($filters['model']) . '%']);
        }
        if (!empty($filters['brand'])) {
            $query->where(['LOWER(ProductBrands.brand_name) LIKE' => '%' . strtolower($filters['brand']) . '%']);
        }
        if (!empty($filters['price1']) && is_numeric($filters['price1'])) {
            $query->where(['Products.price >=' => $filters['price1']]);
        }
        if (!empty($filters['price2']) && is_numeric($filters['price2'])) {
            $query->where(['Products.price <=' => $filters['price2']]);
        }
        if (!empty($filters['quantity1']) && is_numeric($filters['quantity1'])) {
            $query->where(['Products.quantity >=' => $filters['quantity1']]);
        }
        if (!empty($filters['quantity2']) && is_numeric($filters['quantity2'])) {
            $query->where(['Products.quantity <=' => $filters['quantity2']]);
        }
        
        
    
        // Convert results to an array
        $data = $query->toArray();
    
        // Return JSON response
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data]));
        
        return $this->response;
    }
    

    public function ajaxDelete()
    {
        $this->autoRender = false;
        $selectedIds = $this->getRequest()->getData('selectedIds');
        $deleteCount = false;
        if ($selectedIds[0] == "on") {
            $deleteCount = $this->Products->deleteAll([]);
        }else {
            $deleteCount = $this->Products->deleteAll(['Products.id IN' => $selectedIds], false);
        }
        $data = [
            "result" => !empty($deleteCount),
            "count" => intval($deleteCount),
        ];
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['data' => $data])); // Return data as JSON
        return $this->response;
    }

    function getFilteredProductsAjax() {
        $this->autoRender = false;
        $products = $this->Products->find('all');
        $categoryId = $this->getRequest()->getData('categoryId');
        $brandId = $this->getRequest()->getData('brandId');
        $productId = $this->getRequest()->getData('productId');
        if (!empty($categoryId)) {
            $products->where([
                'category_id' => $categoryId
            ]);
        }
        if (!empty($brandId)) {
            $products->where([
                'brand_id' => $brandId
            ]);
        }
        if (!empty($productId)) {
            $products->where([
                'Products.id' => $productId
            ]);
        }
        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'data' => [
                    'passed' => true,
                    'products' => $products
                    ]
                ])); // Return data as JSON
        return $this->response;
        
    }

    public function generateTicket()
    {
        $this->viewBuilder()->disableAutoLayout();
        $this->autoRender = false;

        require_once ROOT . DS . 'vendor' . DS . 'autoload.php';
        $settingsFile = CONFIG . 'settings.json';
        ob_end_clean();
    
        if (!file_exists($settingsFile)) {
            throw new NotFoundException(__('Settings file not found.'));
        }
    
        $settings = json_decode(file_get_contents($settingsFile), true);
    
        // Fetch selected data from request
        $selectedProducts = $this->request->getData('selectedProducts');
        if (empty($selectedProducts)) {
            $this->Flash->error(__('No products selected.'));
            return $this->redirect($this->referer());
        }
    
        // Prepare HTML for tickets
        $html = '<html>
        <head>';
        foreach ($selectedProducts as $product) {
            $html .= '<div style="width: 42mm; height: 32mm; margin: 1mm auto; padding-top:0.2em; border: 0px dashed #000; text-align: center; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.2;">';
    
            if ($settings['include_product_name']) {
                $html .= '<strong>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</strong><br>';
            }
    
            if ($settings['include_barcode'] && !empty($product['ean_13'])) {
                // Example barcode rendering (assuming mPDF barcode library)
                $barcodeHtml = '<barcode code="' . htmlspecialchars($product['ean_13']) . '" type="EAN13" size="0.8" height="1.0" />';
                $html .= $barcodeHtml . '<br>';
            }
    
            if ($settings['include_price']) {
                $html .= '<strong><span>' . number_format(floatval($product['price']), 2) . ' DA</span></strong>';
            }
    
            $html .= '</div></body></html>';
        }
    
        // Generate PDF
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [40, 20], // 40mm x 20mm (4cm x 2cm)
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
        ]);

        $mpdf->WriteHTML($html);
        $time = time();
        // return $this->response
        //     ->withType('application/pdf')
        //     ->withHeader('Content-Disposition', 'inline; filename="Tickets_' . time() . '.pdf"')
        //     ->withStringBody($mpdf->Output('', 'S'));
        
        $pdfContent = $mpdf->Output('', 'S');
        file_put_contents(WWW_ROOT . 'pdf' . DS . 'tickets_' .$time. '.pdf', $pdfContent);
        return $this->response->withFile(WWW_ROOT . 'pdf' . DS . 'tickets_'.$time .'.pdf');
    }
    

    public function addBarcodes()
    {
        // Add barcodes to all products and get the number of updated products
        $updatedCount = $this->CodeUtilities->addBarcodesToAllProducts();
    
        // Return a JSON response with the updated count
        $this->set([
            'success' => true,
            'message' => __("{0} products have been updated with new barcodes.", $updatedCount),
            'updated_count' => $updatedCount,
            '_serialize' => ['success', 'message', 'updated_count'] // Tells CakePHP to serialize the response fields
        ]);
    }

    public function getProductPrice() {
        $this->request->allowMethod(['post', 'ajax']); // Allow only POST and AJAX requests
        $this->autoRender = false;
    
        $response = [];
        
        // Validate the request data
        $data = $this->request->getData();
        if (empty($data['productId'])) {
            $response = [
                'status' => 'error',
                'message' => __('Invalid product ID')
            ];
        } else {
            try {
                // Fetch the product by ID and get its price
                $product = $this->Products->get($data['productId'], ['fields' => ['price']]);
                $response = [
                    'status' => 'success',
                    'price' => $product->price
                ];
            } catch (\Exception $e) {
                // Handle the case where the product is not found
                $response = [
                    'status' => 'error',
                    'message' => __('Product not found')
                ];
            }
        }

        $this->response = $this->response->withType('application/json')
            ->withStringBody(json_encode(['response' => $response])); // Return data as JSON
        return $this->response;
    }

    
    public function importJson()
    {
        $this->autoRender = false;
        $productsFile = WWW_ROOT . 'json/products.json';
            if (!file_exists($productsFile)) {
                throw new NotFoundException(__('products file not found.'));
            }
        $productsData = json_decode(file_get_contents($productsFile), true);
        
        if (empty($productsData)) {
            return $this->response->withStatus(400)->withStringBody('No products data provided');
        }

        $productsTable = TableRegistry::getTableLocator()->get('Products');
        $results = [
            'success' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($productsData as $productData) {
            $product = $productsTable->newEmptyEntity();
            // Map your JSON fields to entity fields
            $product = $productsTable->patchEntity($product, [
                'name' => $productData['name'] ?? '',
                'ean_13' => $productData['Reference'] ?? null,
                'price' => $productData['price'] ?? 0,
                'pmp' => $productData['pmp'] ?? null,
                'quantity' => $productData['quantity'] ?? 0,
                'category_id' => $productData['category_id'] ?? null,
                'store_id' => $productData['store_id'] ?? null,
                'product_id_before_import' => $productData['id'] ?? null,
                // Add other field mappings as needed
            ]);

            if ($productsTable->save($product)) {
                $results['success']++;
            } else {
                $results['errors']++;
                $results['error_details'][] = [
                    'product_id' => $productData['IDProduit'] ?? null,
                    'errors' => $product->getErrors()
                ];
            }
        }
        dd($results);

        $this->set([
            'success' => true,
            'results' => $results,
            '_serialize' => ['success', 'results']
        ]);
    }
    
    
    

    


    
}
