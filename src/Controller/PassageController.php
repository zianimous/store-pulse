<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;

class PassageController extends AppController
{
    /**
     * Start the exercise passage and create a backup of the current DB
     *
     * @param string $date
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function start($date = "")
    {
        // Disable auto render
        $this->autoRender = false;
    
        $response = [
            'success' => false,
            'message' => ''
        ];
    
        // Backup current database
        $backup = $this->backupCurrentDb();
    
        if ($backup['passed']) {
            // Delete orders and product_orders after successful backup
            $deleteResult = $this->deleteOrdersAndProductOrders();
    
            if ($deleteResult['passed']) {
                $response['success'] = true;
                $response['message'] = 'All orders and product orders have been successfully deleted.';
            } else {
                $response['message'] = $deleteResult['error'];
            }
        } else {
            $response['message'] = $backup['error'];
        }
    
        // Return JSON response
        return $this->response
                    ->withType('application/json')
                    ->withStringBody(json_encode($response));
    }
    
    /**
     * Delete all rows from `orders` and `product_orders`
     *
     * @return array
     */
    protected function deleteOrdersAndProductOrders()
    {
        $ordersTable = $this->getTableLocator()->get('Orders');
        $productOrdersTable = $this->getTableLocator()->get('ProductsOrders');
    
        try {
            // Start a transaction
            $ordersTable->getConnection()->transactional(function () use ($ordersTable, $productOrdersTable) {
                // Delete all rows from `orders`
                $ordersTable->deleteAll([]);
    
                // Delete all rows from `product_orders`
                $productOrdersTable->deleteAll([]);
            });
    
            // Success response
            return [
                'passed' => true
            ];
        } catch (\Exception $e) {
    
            // Log error and return failure response
            Log::error('Failed to delete orders and product orders: ' . $e->getMessage());
            return [
                'passed' => false,
                'error' => 'Failed to delete orders and product orders.'
            ];
        }
    }
    
    

    /**
     * Create a backup of the current DB
     *
     * @return array Array containing 'passed' (boolean) and 'error' (string if failed)
     */
    public function backupCurrentDb()
    {
        // Get the database configuration details
        $connection = ConnectionManager::get('default');
        $dbConfig = $connection->config();
        
        // Define the backup directory and file path
        $backupDir = WWW_ROOT . 'Backup';
        $backupFile = $backupDir . DS . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        // Check if the backup directory exists, if not, create it
        if (!is_dir($backupDir)) {
            if (!mkdir($backupDir, 0755, true)) {
                return [
                    'passed' => false,
                    'error' => __('Failed to create backup directory: ' . $backupDir),
                ];
            }
        }
        
        // Check if exec() function is available
        if (!function_exists('exec')) {
            return [
                'passed' => false,
                'error' => __('The exec() function is disabled on this server.'),
            ];
        }
        
        // Command to back up the database (assuming MySQL)
        $backupCommand = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($dbConfig['username']),
            escapeshellarg($dbConfig['password']),
            escapeshellarg($dbConfig['host']),
            escapeshellarg($dbConfig['database']),
            escapeshellarg($backupFile)
        );
        
        // Execute the command
        $output = null;
        $result = null;
        exec($backupCommand, $output, $result);

        // Check if the backup was successful
        if ($result === 0) {
            return [
                'passed' => true
            ];
        } else {
            Log::error('Backup command failed: ' . implode("\n", $output));
            return [
                'passed' => false,
                'error' => __('Failed to create database backup.'),
            ];
        }
    }

    

}
