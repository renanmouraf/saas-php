<?php

namespace App\Models;

use PDO;
use Database;

abstract class BaseModel
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findBy(array $conditions): ?array
    {
        $where = [];
        $values = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $values[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$whereClause} LIMIT 1");
        $stmt->execute($values);
        return $stmt->fetch() ?: null;
    }

    public function findAll(array $conditions = [], string $orderBy = '', int $limit = 0, int $offset = 0): array
    {
        $where = [];
        $values = [];

        if (!empty($conditions)) {
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $values[] = $value;
            }
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $orderClause = !empty($orderBy) ? "ORDER BY {$orderBy}" : '';
        $limitClause = $limit > 0 ? "LIMIT {$limit}" . ($offset > 0 ? " OFFSET {$offset}" : '') : '';

        $query = "SELECT * FROM {$this->table} {$whereClause} {$orderClause} {$limitClause}";
        $stmt = $this->db->prepare($query);
        $stmt->execute($values);
        return $stmt->fetchAll();
    }

    public function insert(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = str_repeat('?, ', count($data) - 1) . '?';

        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $set = [];
        $values = [];

        foreach ($data as $column => $value) {
            $set[] = "{$column} = ?";
            $values[] = $value;
        }

        $values[] = $id;
        $setClause = implode(', ', $set);

        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$setClause} WHERE id = ?");
        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(array $conditions = []): int
    {
        $where = [];
        $values = [];

        if (!empty($conditions)) {
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $values[] = $value;
            }
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM {$this->table} {$whereClause}");
        $stmt->execute($values);
        $result = $stmt->fetch();
        return (int) $result['count'];
    }
}
