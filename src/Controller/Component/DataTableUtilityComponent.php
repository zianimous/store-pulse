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
}
