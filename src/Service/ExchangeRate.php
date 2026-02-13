<?php
namespace App\Service;
class ExchangeRate {
  public static function getEurRate(): float {
    $url = 'https://api.cnb.cz/cnbapi/exrates/daily';
    $json = file_get_contents($url);
    $data = json_decode($json, true);

    foreach ($data['rates'] as $kurs) {
      if ($kurs['currencyCode'] === 'EUR') {
        return $kurs['rate'];
      }
    }
    return 25.0;
  }
}
