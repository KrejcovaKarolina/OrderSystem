<?php
namespace App\Model;

class Company {
  public function __construct(
    private string $companyName,
    private string $cin,
    private ?string $tin,
    public readonly BillingProfile $billingProfile,
  ) {}

  public function getFullName(): string {
    return $this->companyName;
  }

  public function getCin(): string {
    return $this->cin;
  }

  public function getTin(): string {
    return $this->tin;
  }
  public function test() {
    $tooo = 1;
  }
}
