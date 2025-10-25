<?php
declare(strict_types=1);

namespace Gridify\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\ORM\TableRegistry;

class GridifyComponent extends Component
{
    /**
     * Get the table columns, excluding optional columns
     */
    public function getTableColumns(string $tableName, array $exclude = ['created', 'modified']): array
    {
        $connection = TableRegistry::getTableLocator()->get($tableName)->getConnection();
        $columns = $connection->getSchemaCollection()->describe($tableName)->columns();
        return array_diff($columns, $exclude);
    }

    /**
     * Prepare associated data for foreign keys
     * Example: ['category_id' => [1 => 'Category 1', 2 => 'Category 2']]
     */
    public function getAssociatedData(array $associations): array
    {
        $result = [];
        foreach ($associations as $key => $table) {
            $data = TableRegistry::getTableLocator()->get($table)->find('list')->toArray();
            $result[$key] = $data;
        }
        return $result;
    }
}
