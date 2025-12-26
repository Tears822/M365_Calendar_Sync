<?php

namespace M365Sync\Database;

use Medoo\Medoo;
use M365Sync\Exceptions\DatabaseException;

class DatabaseConnection implements DatabaseInterface
{
    private Medoo $medoo;

    public function __construct(array $config)
    {
        try {
            $this->medoo = new Medoo([
                'type' => $config['type'] ?? 'mysql',
                'host' => $config['host'],
                'database' => $config['database'],
                'username' => $config['username'],
                'password' => $config['password'],
                'charset' => $config['charset'] ?? 'utf8'
            ]);
        } catch (\Exception $e) {
            throw new DatabaseException("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): Medoo
    {
        return $this->medoo;
    }

    public function select(string $table, array $columns = ['*'], array $where = []): array
    {
        try {
            return $this->medoo->select($table, $columns, $where);
        } catch (\Exception $e) {
            throw new DatabaseException("Select query failed: " . $e->getMessage());
        }
    }

    public function insert(string $table, array $data): bool
    {
        try {
            $this->medoo->insert($table, $data);
            return true;
        } catch (\Exception $e) {
            throw new DatabaseException("Insert query failed: " . $e->getMessage());
        }
    }

    public function update(string $table, array $data, array $where): bool
    {
        try {
            $this->medoo->update($table, $data, $where);
            return true;
        } catch (\Exception $e) {
            throw new DatabaseException("Update query failed: " . $e->getMessage());
        }
    }

    public function delete(string $table, array $where): bool
    {
        try {
            $this->medoo->delete($table, $where);
            return true;
        } catch (\Exception $e) {
            throw new DatabaseException("Delete query failed: " . $e->getMessage());
        }
    }

    public function query(string $sql): bool
    {
        try {
            $this->medoo->query($sql);
            return true;
        } catch (\Exception $e) {
            throw new DatabaseException("Query execution failed: " . $e->getMessage());
        }
    }
}

