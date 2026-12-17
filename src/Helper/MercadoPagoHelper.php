<?php

namespace MercadoPago\Helper;

class MercadoPagoHelper {

    public static function creditCardBrand($cardNumber) {
        $n = preg_replace("/\D/", '', $cardNumber);
        
        if (strlen($n) < 6) {
            return null;
        }

        $bin = substr($n, 0, 6);
        $binInt = intval($bin);
        $firstDigit = $bin[0];
        $firstTwo = intval(substr($bin, 0, 2));
        $firstThree = intval(substr($bin, 0, 3));

        if ($firstDigit === '4') {
            return 'visa';
        }

        if (($firstTwo >= 51 && $firstTwo <= 55) || ($binInt >= 222100 && $binInt <= 272099)) {
            return 'master';
        }

        if ($firstTwo === 50 || ($firstTwo >= 56 && $firstTwo <= 69)) {
            return 'master'; // ou 'maestro' se preferir diferenciar
        }

        if ($firstTwo === 34 || $firstTwo === 37) {
            return 'amex';
        }

        if (($firstThree >= 300 && $firstThree <= 305) || $firstTwo === 36 || ($firstTwo >= 38 && $firstTwo <= 39)) {
            return 'diners';
        }

        if (preg_match('/^(401178|401179|431274|438935|451416|457393|457631|457632|504175|506699|509[0-9]{3}|627780|636297|636368|6500(31|33|35|51|53|54)|6504(85|86|87|88)|6507(03|04|05)|650901|651652|651653|651654|6550(00|01|02|03|04|05|06|07|08|09|10|11|12|13))$/', $bin)) {
            return 'elo';
        }

        if (preg_match('/^(606282|384146|384147)$/', $bin)) {
            return 'hipercard';
        }

        if (preg_match('/^6042/', $bin)) {
            return 'cabal';
        }

        return null;
    }
    
    public static function dump($data){
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    public static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

}
