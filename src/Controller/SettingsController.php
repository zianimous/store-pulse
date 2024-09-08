<?php
declare(strict_types=1);

// src/Controller/SettingsController.php
namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;

class SettingsController extends AppController
{
    public function index()
    {
        $settingsFile = CONFIG . 'settings.json';

        if (!file_exists($settingsFile)) {
            throw new NotFoundException(__('Settings file not found.'));
        }

        $settings = json_decode(file_get_contents($settingsFile), true);

        $this->set(compact('settings'));
    }

    public function save()
    {
        if ($this->request->is('post')) {
            $settingsFile = CONFIG . 'settings.json';

            $settings = $this->request->getData('settings');

            $settings['maintenance_mode'] = (bool)$settings['maintenance_mode'];
            $settings['print_customer_name'] = (bool)$settings['print_customer_name'];
            $settings['print_order_date'] = (bool)$settings['print_order_date'];
            $settings['print_product_details'] = (bool)$settings['print_product_details'];
            $settings['print_totals'] = (bool)$settings['print_totals'];

            if (file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT)) !== false) {
                $this->Flash->success(__('Settings have been saved.'));
            } else {
                $this->Flash->error(__('Failed to save settings.'));
            }

            return $this->redirect(['action' => 'index']);
        }
    }
}
