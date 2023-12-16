<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

/**
 * DataTableView helper
 */
class DataTableViewHelper extends Helper
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    public function extractHeaderNameFromColumn(string $column) : string {
        
        $columnName = str_replace('_id', '', $column);
        $columnName = str_replace('_', ' ', $columnName);
        return h(ucwords($columnName));
    }
}
