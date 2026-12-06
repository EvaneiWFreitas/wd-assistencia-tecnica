<?php

namespace App\Core;

/** Model base com operações CRUD genéricas sobre uma tabela. */
abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];

    public function find($id): ?array
    {
        return Database::first("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }

    public function all(string $orderBy = null): array
    {
        $order = $orderBy ?: "{$this->primaryKey} DESC";
        return Database::select("SELECT * FROM {$this->table} ORDER BY {$order}");
    }

    public function create(array $data): int
    {
        $data = $this->filter($data);
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );
        return Database::insert($sql, array_values($data));
    }

    public function update($id, array $data): int
    {
        $data = $this->filter($data);
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        return Database::execute("UPDATE {$this->table} SET {$sets} WHERE {$this->primaryKey} = ?", $params);
    }

    public function delete($id): int
    {
        return Database::execute("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }

    public function count(): int
    {
        return (int) Database::value("SELECT COUNT(*) FROM {$this->table}", [], 0);
    }

    protected function filter(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
