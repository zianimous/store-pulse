<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateOrderStatuses extends AbstractMigration
{
    public function change(): void
    {
        // Create the order_statuses table
        $table = $this->table('order_statuses');
        $table->addColumn('status_name', 'string', ['limit' => 255, 'default' => null, 'null' => false])
              ->addColumn('description', 'text', ['default' => null, 'null' => true])
              ->addColumn('created', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => false])
              ->addColumn('modified', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => false])
              ->create();

        // Get current timestamp in the correct format
        $now = (new \DateTime())->format('Y-m-d H:i:s');
        
        // Insert common order statuses
        $this->table('order_statuses')->insert([
            ['status_name' => 'Pending', 'description' => 'Order is pending and awaiting processing', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Processing', 'description' => 'Order is being processed', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Shipped', 'description' => 'Order has been shipped', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Delivered', 'description' => 'Order has been delivered to the customer', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Completed', 'description' => 'Order has been completed', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Cancelled', 'description' => 'Order has been cancelled', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Refunded', 'description' => 'Order has been refunded to the customer', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Returned', 'description' => 'Order has been returned by the customer', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Failed', 'description' => 'Order has failed due to payment or other issues', 'created' => $now, 'modified' => $now],
            ['status_name' => 'On Hold', 'description' => 'Order is on hold due to pending issues or verification', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Awaiting Payment', 'description' => 'Order is awaiting payment from the customer', 'created' => $now, 'modified' => $now],
            ['status_name' => 'Partially Shipped', 'description' => 'Order has been partially shipped', 'created' => $now, 'modified' => $now],
        ])->save();
    }
}
