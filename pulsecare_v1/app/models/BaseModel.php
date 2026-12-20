<?php
// app/models/BaseModel.php - Shared PDO Base Model

require_once __DIR__ . '/../../config/database.php';

abstract class BaseModel {
    protected PDO $db;

    public function __construct() {
        $this->db = getDB();
    }
}
