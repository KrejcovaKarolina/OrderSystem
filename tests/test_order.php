<?php
// Vytvoření "falešné" třídy ExchangeRate s pevným kurzem 25.0.
namespace App\Service {
  class ExchangeRate {
    public static function getEurRate(): float {
      return 25.0; // Pevný kurz pro testování
    }
  }
}

namespace {
  echo __DIR__;
  require_once __DIR__ . '/../vendor/autoload.php';
  use App\Model\BillingProfile;
  use App\Model\Order;
  use App\Model\Person;

  echo '<h1>Automatizovaný test objednávky</h1>';

  // ============================================================================
  // Příprava dat
  // ============================================================================

  $profile = new BillingProfile(
    email: 'test@firma.cz',
    prefix: '+420',
    phone: '123456789',
    streetNo: 'Ulice 10',
    zip: '11000',
    city: 'Praha',
    country: 'CZ',
  );

  $customer = new Person('Petr', 'Novák', $profile);
  $unitPrice = 1000.0;
  $quantity = 2;
  $order = new Order('Test Produkt', $unitPrice, $quantity, $customer);

  // ============================================================================
  // Provedení výpočtů
  // ============================================================================

  $priceWithVat = $order->getPriceWithVAT(); //výsledek 1210
  $totalPrice = $order->getTotalPrice(); //výsledek 2000
  $totalPriceWithVat = $order->getTotalPriceWithVAT(); //2420
  $totalPriceInEur = $order->getTotalPriceInEur(); //96.8

  // ============================================================================
  // Ověřění
  // ============================================================================

  echo '<hr><strong>Scénář:</strong> Objednávka 2 ks za 1000 Kč (Kurz fixován na 25 Kč/EUR)<br><br>';

  // Test 1 - 7: Kontrola načítání dat
  // Test 1
  $name = $order->getFullName();
  if ($name === 'Petr Novák') {
    echo "<span style='color:green'>✅ TEST 1: Jméno se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 1: Chyba - jméno se nenačítá.</span><br>";
  }

  // Test 2
  $email = $order->getEmail();
  if ($email === 'test@firma.cz') {
    echo "<span style='color:green'>✅ TEST 2: Email se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 2: Chyba - email se nenačítá.</span><br>";
  }

  // Test 3
  $phone = $order->getPhone();
  if ($phone === '+420123456789') {
    echo "<span style='color:green'>✅ TEST 3: Telefon se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 3: Chyba - telefon se nenačítá.</span><br>";
  }

  // Test 4
  $address = $order->getAddress();
  $expectedAddress = "Ulice 10\n11000 Praha\nCZ";
  if ($address === $expectedAddress) {
    echo "<span style='color:green'>✅ TEST 4: Adresa se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 4: Chyba - adresa se nenačítá.</span><br>";
  }

  // Test 5
  $product = $order->getProduct();
  if ($product === 'Test Produkt') {
    echo "<span style='color:green'>✅ TEST 5: Produkt se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 5: Chyba - produkt se nenačítá.</span><br>";
  }

  // Test 6
  $testQuantity = $order->getQuantity();
  if ($quantity === $testQuantity) {
    echo "<span style='color:green'>✅ TEST 6: Množství se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 6: Chyba - množství se nenačítá.</span><br>";
  }

  // Test 7
  $unitPriceTest = $order->getPrice();
  if ($unitPrice === $unitPriceTest) {
    echo "<span style='color:green'>✅ TEST 7: Cena za kus bez DPH se načítá správně z profilu.</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 7: Chyba - cena se nenačítá.</span><br>";
  }

  // Test 8: Cena za kus s daní
  if (abs($priceWithVat - 1210) < 0.001) {
    echo "<span style='color:green'>✅ TEST 8: Výpočet ceny za kus s DPH je správně (1210 Kč).</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 8: Chyba! Očekávána cena za kus s DPH 1210 Kč, vyšlo $priceWithVat Kč.</span><br>";
  }

  // Test 9: Celková cena bez daně
  if (abs($totalPrice - 2000) < 0.001) {
    echo "<span style='color:green'>✅ TEST 9: Výpočet celkové ceny bez DPH je správně (2000 Kč).</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 9: Chyba! Očekávána celková cena bez DPH 2000 Kč, vyšlo $totalPrice Kč.</span><br>";
  }

  // Test 10: Celková cena s daní
  if (abs($totalPriceWithVat - 2420) < 0.001) {
    echo "<span style='color:green'>✅ TEST 10: Výpočet celkové ceny s DPH je správně (2420 Kč).</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 10: Chyba! Očekávána celková cena s DPH 2420 Kč, vyšlo $totalPriceWithVat Kč.</span><br>";
  }

  // Test 10: Celková cena v EUR
  if (abs($totalPriceInEur - 96.8) < 0.001) {
    echo "<span style='color:green'>✅ TEST 11: Výpočet celkové ceny v EUR je správně (96,8).</span><br>";
  } else {
    echo "<span style='color:red'>❌ TEST 11: Chyba! Očekávána celková cena v EUR 96,8, vyšlo $totalPriceInEur.</span><br>";
  }
}
?>
