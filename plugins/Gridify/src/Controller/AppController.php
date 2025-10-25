<?php
declare(strict_types=1);

namespace Gridify\Controller;

use App\Controller\AppController as BaseController;

class AppController extends BaseController
{
        public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setHelpers(['Gridify.Gridify']);
    }

}
