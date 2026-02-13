<?php
namespace App\Model;

class Person {
  public function __construct(
    private string $firstName,
    private string $lastName,
    public readonly BillingProfile $billingProfile,
  ) {}

  public function getFullName(): string {
    return "{$this->firstName} {$this->lastName}";
  }
}
