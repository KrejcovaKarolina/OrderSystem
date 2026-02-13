<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Model\BillingProfile;
use App\Model\Company;
use App\Model\Order;
use App\Model\Person;

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $isCompany = isset($_POST['for-company']);
  $firstName = trim(htmlspecialchars($_POST['first-name'] ?? ''));
  $lastName = trim(htmlspecialchars($_POST['last-name'] ?? ''));
  $companyName = trim(htmlspecialchars($_POST['company-name'] ?? ''));
  $cin = trim(htmlspecialchars($_POST['cin'] ?? ''));
  $tin = trim(htmlspecialchars($_POST['tin'] ?? ''));
  $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $prefix = trim(htmlspecialchars($_POST['prefix'] ?? ''));
  $phone = trim($_POST['phone'] ?? '');
  $streetNo = trim(htmlspecialchars($_POST['street-no'] ?? ''));
  $zip = trim(htmlspecialchars($_POST['zip'] ?? ''));
  $city = trim(htmlspecialchars($_POST['city'] ?? ''));
  $country = trim(htmlspecialchars($_POST['country'] ?? ''));
  $product = trim(htmlspecialchars($_POST['product'] ?? ''));
  $quantity = filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_INT);

  $errors = [];
  $allowedPrefixes = ['+420', '+421'];
  $allowedCountries = ['Česko', 'Slovensko'];
  $allowedProducts = ['2290|PHP', '1550|JavaScript', '2950|C#', '1890|HTML/CSS', '3200|React'];
  $cleanPhone = str_replace(' ', '', $phone);
  $cleanZip = str_replace(' ', '', $zip);

  // --- Person / Company validation ---
  if ($isCompany) {
    if (empty($companyName)) {
      $errors[] = 'Název firmy je povinný.';
    }

    if (empty($cin) || !preg_match('/^\d{8}$/', $cin)) {
      $errors[] = 'IČO je povinné a musí obsahovat přesně 8 číslic.';
    }
  } else {
    if (empty($firstName)) {
      $errors[] = 'Jméno je povinné.';
    }

    if (empty($lastName)) {
      $errors[] = 'Příjmení je povinné.';
    }
  }

  // --- Contact validation ---
  if (!$email) {
    $errors[] = 'Zadejte platnou e-mailovou adresu.';
  }

  if (!in_array($prefix, $allowedPrefixes)) {
    $errors[] = 'Vybrána neplatná telefonní předvolba.';
  }

  if (empty($cleanPhone)) {
    $errors[] = 'Telefonní číslo je povinné.';
  } elseif (!preg_match('/^\d{9}$/', $cleanPhone)) {
    $errors[] = 'Telefonní číslo musí obsahovat přesně 9 číslic.';
  }

  // --- Address validation ---
  if (empty($streetNo)) {
    $errors[] = 'Ulice a číslo popisné jsou povinné.';
  } elseif (!preg_match('/\d/', $streetNo)) {
    $errors[] = 'V adrese chybí číslo popisné.';
  }

  if (empty($cleanZip)) {
    $errors[] = 'PSČ je povinné.';
  } elseif (!preg_match('/^\d{5}$/', $cleanZip)) {
    $errors[] = 'PSČ musí obsahovat přesně 5 číslic.';
  }

  if (empty($city)) {
    $errors[] = 'Město je povinné.';
  }

  if (!in_array($country, $allowedCountries)) {
    $errors[] = 'Vybrán neplatný stát.';
  }

  if (empty($product) || !in_array($product, $allowedProducts)) {
    $errors[] = 'Vyberte si prosím produkt ze seznamu.';
  }

  if ($quantity === false || $quantity < 1) {
    $errors[] = 'Množství musí být alespoň 1 kus.';
  }

  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php');
    exit();
  }

  // --- Order validation ---
  if (empty($product)) {
    $errors[] = 'Vyberte si prosím produkt ze seznamu.';
  }

  if ($quantity === false || $quantity < 1) {
    $errors[] = 'Množství musí být alespoň 1 kus.';
  }

  // --- Order processing ---
  $productParts = explode('|', $product);
  $price = (int) ($productParts[0] ?? 0);
  $productName = $productParts[1] ?? 'Neznámý produkt';

  $address = new BillingProfile($email, $prefix, $cleanPhone, $streetNo, $cleanZip, $city, $country);

  if ($isCompany) {
    $customer = new Company($companyName, $cin, $tin, $address);
  } else {
    $customer = new Person($firstName, $lastName, $address);
  }

  $order = new Order($productName, $price, $quantity, $customer);

  $_SESSION['current_order'] = $order;
  header('Location: thankYou.php');
  exit();
}
