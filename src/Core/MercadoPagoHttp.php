<?php

namespace MercadoPagoWebflix\Core;

use GuzzleHttp\Client;

class MercadoPagoHttp {
    protected Client $http;
    protected $config;

    const BASE_URL = 'https://api.mercadopago.com/';
    const AUTH_URL = 'https://auth.mercadopago.com/authorization';

    public function __construct(array $config = []) {

        $defaultConfig = array(
            'base_uri' => self::BASE_URL,
            'timeout' => 30,
            'headers' => array(
                'content-type' => 'application/json',
                'user-agent' => 'SDK PHP Webflix'
            )
        );

        $this->config = array_merge($defaultConfig, $config);

        $this->http = new Client($this->config);
    }
}
