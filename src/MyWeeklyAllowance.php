<?php

namespace App;

class MyWeeklyAllowance
{
    private array $accounts = [];

    public function createAccount(string $name): void
    {
        $this->accounts[$name] = [
            'balance' => 0,
            'allowance' => 0
        ];
    }

    public function getBalance(string $name): int
    {
        return $this->accounts[$name]['balance'];
    }

    public function deposit(string $name, int $amount): void
    {
        $this->accounts[$name]['balance'] += $amount;
    }

    public function spend(string $name, int $amount): void
    {
        if ($amount > $this->accounts[$name]['balance']) {
            throw new \Exception("Solde insuffisant");
        }
        $this->accounts[$name]['balance'] -= $amount;
    }

    public function setWeeklyAllowance(string $name, int $amount): void
    {
        $this->accounts[$name]['allowance'] = $amount;
    }

    public function getAllowance(string $name): int
    {
        return $this->accounts[$name]['allowance'];
    }

    public function applyWeeklyAllowance(string $name): void
    {
        $this->accounts[$name]['balance'] += $this->accounts[$name]['allowance'];
    }
}
