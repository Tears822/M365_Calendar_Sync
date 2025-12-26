<?php

namespace M365Sync\Database;

interface DatabaseInterface
{
    public function getConnection();
    public function select(string $table, array $columns = ['*'], array $where = []): array;
    public function insert(string $table, array $data): bool;
    public function update(string $table, array $data, array $where): bool;
    public function delete(string $table, array $where): bool;
    public function query(string $sql): bool;
}

