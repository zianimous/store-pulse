<?php
declare(strict_types=1);

namespace Gridify\View\Helper;

use Cake\View\Helper;
use Cake\View\Helper\HtmlHelper;

class GridifyHelper extends Helper
{
    public $helpers = ['Html'];

    public function translateColumns(array $columns): array
    {
        $translated = [];
        foreach ($columns as $column) {
            $name = str_replace('_id', '', $column);
            $translated[$column] = __(ucfirst($name));
        }
        return $translated;
    }
}
