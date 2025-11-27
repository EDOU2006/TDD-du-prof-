<?php

use PHPUnit\Framework\TestCase;
use App\MyWeeklyAllowance;

class MyWeeklyAllowanceTest extends TestCase
{
    private MyWeeklyAllowance $wallet;

    protected function setUp(): void
    {
        $this->wallet = new MyWeeklyAllowance();
        $this->wallet->createAccount("Amadou");
    }

    public function testAccountStartsAtZero()
    {
        $this->assertEquals(0, $this->wallet->getBalance("Amadou"));
    }

    public function testDepositIncreasesBalance()
    {
        $this->wallet->deposit("Amadou", 50);
        $this->assertEquals(50, $this->wallet->getBalance("Amadou"));
    }

    public function testSpendDecreasesBalance()
    {
        $this->wallet->deposit("Amadou", 100);
        $this->wallet->spend("Amadou", 40);

        $this->assertEquals(60, $this->wallet->getBalance("Amadou"));
    }

    public function testCannotSpendMoreThanBalance()
    {
        $this->expectException(Exception::class);
        $this->wallet->spend("Amadou", 20);
    }

    public function testSetWeeklyAllowance()
    {
        $this->wallet->setWeeklyAllowance("Amadou", 15);

        $this->assertEquals(15, $this->wallet->getAllowance("Amadou"));
    }

    public function testApplyWeeklyAllowance()
    {
        $this->wallet->setWeeklyAllowance("Amadou", 10);
        $this->wallet->applyWeeklyAllowance("Amadou");

        $this->assertEquals(10, $this->wallet->getBalance("Amadou"));
    }
}
