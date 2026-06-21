<?php

namespace App\Models;

use CodeIgniter\Model;

class StockHistoryModel extends Model
{
    protected $table = 'stock_records';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'quantity', 'added_by', 'note', 'created_at'];
    protected $useTimestamps = false; // created_at handled manually

    public function ensureTable(): void
    {
        $db = $this->db;
        $exists = $db->query("SHOW TABLES LIKE 'stock_records'")->getResultArray();
        if (!$exists) {
            $sql = "CREATE TABLE `stock_records` (
                `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT,
                `product_id` INT(5) UNSIGNED NOT NULL,
                `quantity` INT(5) NOT NULL,
                `added_by` VARCHAR(255) NOT NULL,
                `note` TEXT NULL,
                `created_at` DATETIME NULL,
                CONSTRAINT `pk_stock_records` PRIMARY KEY(`id`)
            ) DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci";
            $db->query($sql);
        }
    }
}