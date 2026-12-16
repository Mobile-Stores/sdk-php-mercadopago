# sdk-php-mercadopago
SDK PHP Apis Mercado Pago (OAuth 2.0)

Requer PHP >= 7.4 e Guzzle 7.

## Instalação

```bash
composer require webflixtec/sdk-php-mercadopago
```

## Fluxo OAuth (Authorization Code + PKCE)

### 1. Redirecionar o vendedor para autorizar

```php
$oauth = new \MercadoPagoWebflix\OAuth();

$oauth->setClientId('APP_ID')
      ->setRedirectUri('https://seudominio.com.br/mercadopago/callback');

$state = $oauth->gerarState();
$pkce  = $oauth->gerarPkce();

$_SESSION['mp_state'] = $state;
$_SESSION['mp_code_verifier'] = $pkce['code_verifier'];

header('Location: ' . $oauth->urlAutorizacao($state, $pkce['code_challenge']));
```

### 2. Callback: trocar o `code` pelo token

```php
$oauth->setClientId('APP_ID')
      ->setClientSecret('CLIENT_SECRET')
      ->setRedirectUri('https://seudominio.com.br/mercadopago/callback');

$token = $oauth->obterToken($_GET['code'], $_SESSION['mp_code_verifier']);

$token->access_token;
$token->refresh_token;
$token->user_id;
$token->expires_in;
```

### 3. Renovar o token

```php
$novo = $oauth->renovarToken($token->refresh_token); // salve o novo refresh_token
```

### 4. Dados da conta vinculada

```php
$oauth->setToken($token->access_token);
$oauth->usuario();
```

## Métodos

| Método | Descrição |
|---|---|
| `gerarState()` | State aleatório por tentativa |
| `gerarPkce()` | `code_verifier` + `code_challenge` (S256) |
| `urlAutorizacao($state, $codeChallenge = null)` | URL de autorização |
| `obterToken($code, $codeVerifier = null, $testToken = false)` | `authorization_code` |
| `renovarToken($refreshToken)` | `refresh_token` |
| `tokenAplicacao()` | `client_credentials` (conta própria) |
| `usuario()` | `GET users/me` com o token definido |

## Exceções

Todas as falhas lançam `MercadoPagoWebflix\Exceptions\MercadoPagoException`.
