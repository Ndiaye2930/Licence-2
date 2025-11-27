<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class BaseModel {
    protected PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
}
