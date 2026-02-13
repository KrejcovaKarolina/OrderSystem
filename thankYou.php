<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Model\Company;

session_start();

if (!isset($_SESSION['current_order'])) {
  header('Location: index.php');
  exit();
}

$order = $_SESSION['current_order'];
$customer = $order->customer;
?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="https://krejcovaKarolina.cz/Logo-simple-gray.svg" />
  <link rel="stylesheet" href="./assets/style.css">
  <title>Děkujeme za objednávku</title>
</head>
<body>
  <div class="thank-you-container">
  <h1>Objednávka byla úspěšně odeslána!</h1>
    <p class="product">Děkujeme za zakoupení kurzu.</p>
      
    <div class="order-summary">
      <h2>Souhrn objednávky</h2>
      <ul>
        <li>Kurz: 
          <?= htmlspecialchars($order->getProduct()) ?>
        </li>
        <li>Množství:
          <?= $order->getQuantity() ?> ks
        </li>
        <li>Cena s DPH za kus:
          <?= number_format($order->getPriceWithVAT(), 2, ',', ' ') ?> Kč
        </li>
        <li>Celkem s DPH:
          <?= number_format($order->getTotalPriceWithVAT(), 2, ',', ' ') ?> Kč
        </li>
        <li>Celkem v EUR:
          <?= number_format($order->getTotalPriceInEur(), 2, ',', ' ') ?> €
        </li>
      </ul>
    </div>

    <div class="shipping-details">
      <h2>Fakturační údaje</h2>
      <ul>
        <li>
          <?= htmlspecialchars($order->getFullName()) ?>
        </li>
        <?php if ($customer instanceof Company): ?>
          <li>IČO:
            <?= htmlspecialchars($customer->getCin()) ?>
          </li>
          <?php if (!empty($customer->getTin())): ?>
            <li>DIČ:
              <?= htmlspecialchars($customer->getTin()) ?>
            </li>
          <?php endif; ?>
        <?php endif; ?>
        <li>
          <?= nl2br(htmlspecialchars($order->getAddress())) ?>
        </li>
        <li>Tel:
          <?= htmlspecialchars($order->getPhone()) ?>
        </li>
        <li>Email:
          <?= htmlspecialchars($order->getEmail()) ?>
        </li>
      </ul>
    </div>

    <button class="home">
      <a href="index.php" class="btn">Zpět na úvod</a>
    </button>
  </div>
  <?php unset($_SESSION['current_order']); ?>
</body>

</html>