<?php
namespace App\Model;

use App\Service\ExchangeRate;

class Order {
  public function __construct(
    private string $product,
    private float $unitPrice,
    private int $quantity,
    public readonly Person|Company $customer,
  ) {}

  public function getFullName(): string {
    return $this->customer->getFullName();
  }

  public function getEmail(): string {
    return $this->customer->billingProfile->getEmail();
  }

  public function getPhone(): string {
    return $this->customer->billingProfile->getPhone();
  }

  public function getAddress(): string {
    return $this->customer->billingProfile->getAddress();
  }

  public function getProduct(): string {
    return $this->product;
  }

  public function getQuantity(): int {
    return $this->quantity;
  }

  public function getPrice(): float {
    return $this->unitPrice;
  }

  public function getPriceWithVAT(): float {
    return $this->getPrice() * 1.21;
  }

  public function getTotalPrice(): float {
    return $this->getPrice() * $this->quantity;
  }

  public function getTotalPriceWithVAT(): float {
    return $this->getPriceWithVAT() * $this->quantity;
  }

  public function getTotalPriceInEur(): float {
    return $this->getTotalPriceWithVAT() / ExchangeRate::getEurRate();
  }
}
