<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

/**
 * Math helper
 */
class MathHelper extends Helper
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    
    public function format(float $number, int $depth = 2) : string {
        return number_format($number, $depth, '.', ' ');
    }
}
