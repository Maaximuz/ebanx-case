<?php

namespace App\Repository;

class AccountRepository
{
    private string $file = 'data.json';

    public function find(string $id): ?float
    {
        if (!file_exists($this->file)) {
            return null;
        }
        
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        return $data[$id] ?? null;
    }

    public function save(string $id, float $balance): void
    {
        $data = file_exists($this->file) 
            ? json_decode(file_get_contents($this->file), true) 
            : [];

        $data[$id] = $balance;
        file_put_contents($this->file, json_encode($data));
    }

    public function reset(): void
    {
        if (file_exists($this->file)) {
            unlink($this->file);
        }
    }
}