<?php

namespace MercadoPagoWebflix\Helper;

class MercadoPagoHelper {

    public static function dump($data){
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    public static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

}
