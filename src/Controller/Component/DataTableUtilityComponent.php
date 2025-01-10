<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\ORM\TableRegistry;

/**
 * DataTableUtility component
 */
class DataTableUtilityComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    /**
     * Get the table schema for a given table name.
     *
     * @param string $tableName
     * @return TableSchema
     */
    public function getTableColumns($tableName)
    {
        $connection = TableRegistry::getTableLocator()->get('Products')->getConnection();
        return $connection->getSchemaCollection()->describe($tableName)->columns();
    }

    public function generateBarcode(string $barcode): string
    {
        // Use a barcode generation library or external service here.
        return 'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($barcode) . '&code=Code128&dpi=96';
    }

    /**
     * Generate a QR code image URL (Placeholder function).
     */
    public function generateQRCode(string $data): string
    {
        // Use a QR code generation library or external service here.
        return 'https://api.qrserver.com/v1/create-qr-code/?data=' . urlencode($data) . '&size=50x50';
    }
}
