<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

session_start();

$oauth = new \MercadoPagoWebflix\OAuth();

$oauth->setClientId('APP_ID')
      ->setRedirectUri('https://seudominio.com.br/mercadopago/callback');

$state = $oauth->gerarState();
$pkce = $oauth->gerarPkce();

// guarde para validar no callback
$_SESSION['mp_state'] = $state;
$_SESSION['mp_code_verifier'] = $pkce['code_verifier'];

header('Location: ' . $oauth->urlAutorizacao($state, $pkce['code_challenge']));
exit;
