<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class InsertDefaultUserRoles extends AbstractMigration
{
    public function up(): void
    {
        $rows = [
            [
                'id' => '1',
                'role_name' => 'Admin',
                'created_at' => date('Y-m-d H:i:s'),
                'modified_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => '2',
                'role_name' => 'Seller',
                'created_at' => date('Y-m-d H:i:s'),
                'modified_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->table('user_roles')->insert($rows)->saveData();

        $this->execute("
            ALTER TABLE `stores` CHANGE `slug` `slug` VARCHAR(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NULL COMMENT 'Used for subdomain routing or URLs'; 
        ");
    }

    public function down(): void
    {
        $this->execute("DELETE FROM user_roles WHERE id IN ('1', '2');");
    }
}
