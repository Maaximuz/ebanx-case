<?php

namespace App\Service;

use App\Repository\AccountRepository;

class AccountService
{
    private AccountRepository $repository;

    public function __construct()
    {
        $this->repository = new AccountRepository();
    }

    public function reset(): void
    {
        $this->repository->reset();
    }

    public function getBalance(string $accountId): ?float
    {
        return $this->repository->find($accountId);
    }

    public function deposit(string $destination, float $amount): array
    {
        $currentBalance = $this->repository->find($destination) ?? 0;
        $newBalance = $currentBalance + $amount;
        
        $this->repository->save($destination, $newBalance);

        return [
            'destination' => [
                'id' => $destination, 
                'balance' => $newBalance
            ]
        ];
    }

    public function withdraw(string $origin, float $amount): ?array
    {
        $currentBalance = $this->repository->find($origin);

        if ($currentBalance === null) {
            return null;
        }

        $newBalance = $currentBalance - $amount;
        $this->repository->save($origin, $newBalance);

        return [
            'origin' => [
                'id' => $origin, 
                'balance' => $newBalance
            ]
        ];
    }

    public function transfer(string $origin, string $destination, float $amount): ?array
    {
        $originBalance = $this->repository->find($origin);

        if ($originBalance === null) {
            return null;
        }

        $newOriginBalance = $originBalance - $amount;
        $this->repository->save($origin, $newOriginBalance);

        $destBalance = $this->repository->find($destination) ?? 0;
        $newDestBalance = $destBalance + $amount;
        $this->repository->save($destination, $newDestBalance);

        return [
            'origin' => ['id' => $origin, 'balance' => $newOriginBalance],
            'destination' => ['id' => $destination, 'balance' => $newDestBalance]
        ];
    }
}