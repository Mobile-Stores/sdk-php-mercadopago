<?php

namespace MercadoPago\Core;

class MercadoPagoController extends MercadoPagoHttp{
    protected $token;
    protected $publicKey;

    public function __construct(array $config = []) {
        parent::__construct($config);
    }

    public function getToken(){
        return $this->token;
    }

    public function setToken($token) {
        $this->token = $token;
        return $this;
    }
    
    public function getPublicKey() {
        return $this->publicKey;
    }

    public function setPublicKey($publicKey): self {
        $this->publicKey = $publicKey;
        return $this;
    }
}
