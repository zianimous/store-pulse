<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class SupportMessage extends Entity
{
    protected array $_accessible = [
        'store_id' => true,
        'name' => true,
        'email' => true,
        'subject' => true,
        'message' => true,
        'status' => true,
        'is_read' => true,
        'created' => true,
        'modified' => true,
        'store' => true,
    ];
}

