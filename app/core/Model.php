<?php
/**
 * Fresh Laundry POS - Base Model
 */

abstract class Model
{
    protected mysqli $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}
