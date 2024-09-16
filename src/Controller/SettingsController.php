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

    public function advanced()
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
    
            // Load existing settings from the file
            if (file_exists($settingsFile)) {
                $existingSettings = json_decode(file_get_contents($settingsFile), true);
            } else {
                $existingSettings = [];
            }
    
            // Get the submitted settings from the form
            $submittedSettings = $this->request->getData('settings');
    
            // Ensure boolean values are set correctly for the submitted settings
            $submittedSettings['maintenance_mode'] = !empty($submittedSettings['maintenance_mode']) ? (bool)$submittedSettings['maintenance_mode'] : false;
            $submittedSettings['print_order_date'] = !empty($submittedSettings['print_order_date']) ? (bool)$submittedSettings['print_order_date'] : false;
            $submittedSettings['print_product_details'] = !empty($submittedSettings['print_product_details']) ? (bool)$submittedSettings['print_product_details'] : false;
            $submittedSettings['print_totals'] = !empty($submittedSettings['print_totals']) ? (bool)$submittedSettings['print_totals'] : false;
            $submittedSettings['auto_passage'] = !empty($submittedSettings['auto_passage']) ? (bool)$submittedSettings['auto_passage'] : false;
    
            // Merge submitted settings with existing settings
            $settings = array_merge($existingSettings, $submittedSettings);
    
            // Save the merged settings to the file
            if (file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT)) !== false) {
                $this->Flash->success(__('Settings have been saved.'));
            } else {
                $this->Flash->error(__('Failed to save settings.'));
            }
    
            return $this->redirect(['action' => 'index']);
        }
    }
    
}
