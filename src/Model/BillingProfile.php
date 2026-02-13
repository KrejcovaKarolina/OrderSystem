<?php
namespace App\Model;
class BillingProfile {
  public function __construct(
    private string $email,
    private string $prefix,
    private string $phone,
    private string $streetNo,
    private string $zip,
    private string $city,
    private string $country,
  ) {}

  public function getEmail(): string {
    return $this->email;
  }

  public function getPhone(): string {
    return "{$this->prefix}{$this->phone}";
  }

  public function getAddress(): string {
    return "{$this->streetNo}\n{$this->zip} {$this->city}\n{$this->country}";
  }
}
