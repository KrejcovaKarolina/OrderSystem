<?php
session_start();
$formData = $_SESSION['form_data'] ?? [];
?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="https://krejcovaKarolina.cz/Logo-simple-gray.svg" />
  <link rel="stylesheet" href="./assets/style.css">
  <title>Objednávkový systém | Krejčová Karolína</title>
</head>
<body>
  <h1>Objednávkový systém</h1>
  <?php if (!empty($_SESSION['errors'])): ?>
    <div class="error-box">
      <strong>Během odesílání došlo k chybám:</strong>
      <ul>
        <?php foreach ($_SESSION['errors'] as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php unset($_SESSION['errors']); ?>
  <?php endif; ?>

  <form action="processOrder.php" method="post">
    <!-- BUSINESS PURCHASE CHECKBOX-->
    <div class="input-group-checkbox">
      <input type="checkbox" name="for-company" id="for-company" 
        <?= !empty($formData['for-company']) ? 'checked' : '' ?> 
      />
      <label for="for-company">Nakupuji na firmu</label>
    </div>

    <!-- PERSON NAME -->
    <label for="first-name" class="toggle-person-field">Jméno *</label>
    <input type="text" name="first-name" id="first-name" class="required-field toggle-person-field" autocomplete="given-name" 
      value="<?= htmlspecialchars($formData['first-name'] ?? '') ?>"
    />
    <label for="last-name" class="toggle-person-field">Příjmení *</label>
    <input type="text" name="last-name" id="last-name" class="required-field toggle-person-field" 
      value="<?= htmlspecialchars($formData['last-name'] ?? '') ?>" 
    />

    <!-- COMPANY -->
    <label for="company-name" class="toggle-company-field">Název firmy *</label>
    <input type="text" name="company-name" id="company-name" class="required-field toggle-company-field" 
      value="<?= htmlspecialchars($formData['company-name'] ?? '') ?>"
    />
    <label for="cin" class="toggle-company-field">IČO *</label>
    <input type="text" inputmode="numeric" name="cin" id="cin" class="required-field toggle-company-field" pattern="[0-9]{8}" title="IČO musí obsahovat 8 číslic" 
      value="<?= htmlspecialchars($formData['cin'] ?? '') ?>"
    />
    <label for="tin" class="toggle-company-field">DIČ</label>
    <input type="text" name="tin" id="tin" class="toggle-company-field" pattern="^(CZ[0-9]{8,10}|SK[0-9]{10})$" title="DIČ musí začínat CZ (8-10 číslic) nebo SK (10 číslic)" 
      value="<?= htmlspecialchars($formData['tin'] ?? '') ?>"
    />

    <!-- CONTACT DETAILS -->
    <label for="email">Email *</label>
    <input type="email" name="email" id="email" class="required-field" autocomplete="email" 
      value="<?= htmlspecialchars($formData['email'] ?? '') ?>" 
    />
    <label for="phone">Telefon *</label>
    <div class="input-group">
      <select name="prefix" id="prefix">
        <option value="+420" 
          <?= ($formData['prefix'] ?? '') === '+420' ? 'selected' : '' ?>>+420
        </option>
        <option value="+421" 
          <?= ($formData['prefix'] ?? '') === '+421' ? 'selected' : '' ?>>+421
        </option>
      </select>
      <input type="tel" name="phone" id="phone" class="required-field" pattern="[0-9]{9}" title="Telefon musí být ve formátu 123456789" autocomplete="tel-national" 
        value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" 
      />
    </div>

    <!-- ADDRESS -->
    <label for="street-no">Ulice a číslo popisné *</label>
    <input type="text" name="street-no" id="street-no" class="required-field" pattern=".*\s\d+.*" title="Musí obsahovat ulici a číslo popisné." 
      value="<?= htmlspecialchars($formData['street-no'] ?? '') ?>"
     />
    <label for="zip">PSČ *</label>
    <input type="text" inputmode="numeric" name="zip" id="zip" class="required-field" pattern="[0-9]{5}" title="PSČ musí být ve formátu 12345" 
      value="<?= htmlspecialchars($formData['zip'] ?? '') ?>"
     />
    <label for="city">Město *</label>
    <input type="text" name="city" id="city" class="required-field" 
      value="<?= htmlspecialchars($formData['zip'] ?? '') ?>"
     />
    <label for="country">Země *</label>
    <select name="country" id="country" autocomplete="country">
      <option value="Česko" 
        <?= ($formData['country'] ?? '') === 'Česko' ? 'selected' : '' ?>>Česko
      </option>
      <option value="Slovensko
        <?= ($formData['country'] ?? '') === 'Slovensko' ? 'selected' : '' ?>">Slovensko
      </option>
    </select>

    <!-- PRODUCT SELECTION AND QUANTITY -->
    <label for="product">Vyberte kurz a zadejte množství *</label>
    <div class="input-group">
      <select name="product" id="product" class="required-field">
        <option value="" disabled selected>--- Vyberte kurz ---</option>
        <option value="2290|PHP" 
          <?= ($formData['product'] ?? '') === '2290|PHP' ? 'selected' : '' ?>>Základy PHP (bez DPH: 2 290 Kč)
        </option>
        <option value="1550|JavaScript" 
          <?= ($formData['product'] ?? '') === '1550|JavaScript'
            ? 'selected'
            : '' ?>>JavaScript moderně (bez DPH: 1 550 Kč)
        </option>
        <option value="2950|C#" 
          <?= ($formData['product'] ?? '') === '2950|C#' ? 'selected' : '' ?>>C# pro začátečníky (bez DPH: 2 950 Kč)
        </option>
        <option value="1890|HTML/CSS" 
          <?= ($formData['product'] ?? '') === '1890|HTML/CSS' ? 'selected' : '' ?>>HTML & CSS (bez DPH: 1 890 Kč)
        </option>
        <option value="3200|React" 
          <?= ($formData['product'] ?? '') === '3200|React' ? 'selected' : '' ?>>React Masterclass (bez DPH: 3 200 Kč)
        </option>
      </select>
      <input type="number" name="quantity" id="quantity" class="required-field" min="1" placeholder="ks" 
        value="<?= htmlspecialchars($formData['quantity'] ?? '') ?>"
      />
    </div>
    <p class="required-note">* Povinné údaje</p>

    <!-- PRICE, SUBMIT BUTTON -->
    <div class="total-price-with-vat">cena s dph</div>
    <div class="total-price">cena bez dph</div>
    <button class="submit-btn" disabled>Odeslat objednávku</button>
    <?php unset($_SESSION['form_data']); ?>
  </form>
  <script src="./assets/script.js"></script>
</body>
</html>