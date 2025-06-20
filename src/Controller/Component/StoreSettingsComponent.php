<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Exception\NotFoundException;

/**
 * StoreSettings Component
 */
class StoreSettingsComponent extends Component
{
    use LocatorAwareTrait;

    protected array $settings = [];

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->loadSettings();
    }

    protected function loadSettings(): void
    {
        $storeId = $this->getCurrentStoreId(); // Customize this method as needed

        $storeSettingsTable = $this->getTableLocator()->get('StoreSettings');

        try {
            $storeSettings = $storeSettingsTable->get($storeId)->toArray();
            $this->settings = $storeSettings;
        } catch (RecordNotFoundException $e) {
            // Fallback to settings.json
            $settingsFile = CONFIG . 'settings.json';

            if (!file_exists($settingsFile)) {
                throw new NotFoundException(__('Settings file not found.'));
            }

            $defaultSettings = json_decode(file_get_contents($settingsFile), true);
            $this->settings = $defaultSettings ?? [];
        }
    }

    /**
     * Return all settings
     */
    public function getAll(): array
    {
        return $this->settings;
    }

    /**
     * Get a specific setting by key
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    /**
     * You can modify this to return store id from session or subdomain etc.
     */
    protected function getCurrentStoreId(): string
    {
        // Example: return from session
        return (string) $this->getController()->getRequest()->getSession()->read('store_id') ?? '';
    }
}
