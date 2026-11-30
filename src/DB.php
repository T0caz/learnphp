<?php
namespace App;

use PDO;

class DB {
    private PDO $conn;

    public function __construct() {
        $this->conn = new PDO('sqlite:' . (getenv('DB_DATABASE') ?: __DIR__ . '/../db.sqlite'));
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function all($table, $class) {
        $result = $this->conn->query("SELECT * FROM $table");
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetchAll();
    }

    public function insert($table, $fields) {
        $columns = implode(', ', array_keys($fields));
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $this->conn->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)")
            ->execute(array_values($fields));
    }

    public function find($table, $class, $id) {
        $result = $this->conn->prepare("SELECT * FROM $table WHERE id = ?");
        $result->execute([$id]);
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetch();
    }

    public function where($table, $class, $fieldName, $value) {
        $result = $this->conn->prepare("SELECT * FROM $table WHERE $fieldName = ?");
        $result->execute([$value]);
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetchAll();
    }

    public function update($table, $fields, $id) {
        $assignments = implode(', ', array_map(fn ($name) => "$name = ?", array_keys($fields)));
        $this->conn->prepare("UPDATE $table SET $assignments WHERE id = ?")
            ->execute([...array_values($fields), $id]);
    }

    public function delete($table, $id) {
        $this->conn->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);
    }
}
