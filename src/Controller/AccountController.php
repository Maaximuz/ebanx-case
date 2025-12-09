<?php

namespace App\Controller;

use App\Service\AccountService;

class AccountController
{
    private AccountService $service;

    public function __construct()
    {
        $this->service = new AccountService();
    }

    public function reset(): void
    {
        $this->service->reset();
        http_response_code(200);
        echo 'OK';
    }

    public function getBalance(array $query): void
    {
        $id = $query['account_id'] ?? null;
        $balance = $this->service->getBalance((string)$id);

        if ($balance !== null) {
            http_response_code(200);
            echo $balance;
            return;
        }

        http_response_code(404);
        echo 0;
    }

    public function handleEvent(array $input): void
    {
        $type = $input['type'] ?? '';
        $result = null;

        if ($type === 'deposit') {
            $result = $this->service->deposit($input['destination'], $input['amount']);
        } 
        
        if ($type === 'withdraw') {
            $result = $this->service->withdraw($input['origin'], $input['amount']);
        }

        if ($type === 'transfer') {
            $result = $this->service->transfer($input['origin'], $input['destination'], $input['amount']);
        }

        if ($result) {
            http_response_code(201);
            echo json_encode($result);
            return;
        }

        http_response_code(404);
        echo 0;
    }
}