<?php
declare(strict_types=1);

namespace Gridify;

use Cake\Core\BasePlugin;
use Cake\Core\PluginApplicationInterface;

class Plugin extends BasePlugin
{
    public function bootstrap(PluginApplicationInterface $app): void
    {
        parent::bootstrap($app);
        // Optional: load plugin config or initialize logic here
    }
}
