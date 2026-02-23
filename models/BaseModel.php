<?php

class BaseModel
{
    protected $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getConnection()
    {
        return $this->conn;
    }
}
