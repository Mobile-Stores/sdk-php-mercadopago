<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

session_start();

$oauth = new \MercadoPagoWebflix\OAuth();

$oauth->setClientId('APP_ID')
      ->setClientSecret('CLIENT_SECRET')
      ->setRedirectUri('https://seudominio.com.br/mercadopago/callback');

try{

    if(!isset($_GET['state']) || $_GET['state'] !== ($_SESSION['mp_state'] ?? null)){
        http_response_code(403);
        exit('State inválido.');
    }

    // use testToken = true para gerar token de teste
    $token = $oauth->obterToken($_GET['code'], $_SESSION['mp_code_verifier'] ?? null, false);

    // salvar (criptografados): access_token, refresh_token, user_id, expires_in
    \MercadoPagoWebflix\Helper\MercadoPagoHelper::dump($token);

    // dados da conta vinculada
    $oauth->setToken($token->access_token);
    \MercadoPagoWebflix\Helper\MercadoPagoHelper::dump($oauth->usuario());

    // renovação (job/fila antes do expires_in)
    // $novo = $oauth->renovarToken($token->refresh_token);

} catch (\MercadoPagoWebflix\Exceptions\MercadoPagoException $ex) {

    \MercadoPagoWebflix\Helper\MercadoPagoHelper::dump($ex);

}
