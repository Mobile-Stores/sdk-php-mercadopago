<?php

namespace MercadoPagoWebflix;

use Exception;
use GuzzleHttp\Exception\RequestException;
use MercadoPagoWebflix\Core\MercadoPagoController;
use MercadoPagoWebflix\Enum\GrantType;
use MercadoPagoWebflix\Exceptions\MercadoPagoException;
use MercadoPagoWebflix\Helper\MercadoPagoHelper;

class OAuth extends MercadoPagoController{

    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;

    public function getClientId(){
        return $this->clientId;
    }

    public function setClientId($clientId) {
        $this->clientId = $clientId;
        return $this;
    }

    public function getClientSecret(){
        return $this->clientSecret;
    }

    public function setClientSecret($clientSecret) {
        $this->clientSecret = $clientSecret;
        return $this;
    }

    public function getRedirectUri(){
        return $this->redirectUri;
    }

    public function setRedirectUri($redirectUri) {
        $this->redirectUri = $redirectUri;
        return $this;
    }

    /**
     * Gera um state aleatório (único por tentativa, sem dados sensíveis).
     */
    public function gerarState(): string {
        return bin2hex(random_bytes(16));
    }

    /**
     * Gera o par PKCE (S256).
     * Guarde o code_verifier (ex.: sessão) até a troca do code pelo token.
     */
    public function gerarPkce(): array {
        $codeVerifier = MercadoPagoHelper::base64UrlEncode(random_bytes(48));
        $codeChallenge = MercadoPagoHelper::base64UrlEncode(hash('sha256', $codeVerifier, true));

        return [
            'code_verifier' => $codeVerifier,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ];
    }

    /**
     * Monta a URL para o vendedor autorizar a aplicação.
     *
     * @param string $state Identificador único da tentativa (valide no retorno).
     * @param string|null $codeChallenge Informe para usar PKCE.
     */
    public function urlAutorizacao(string $state, ?string $codeChallenge = null): string {
        $query = [
            'client_id' => $this->getClientId(),
            'response_type' => 'code',
            'platform_id' => 'mp',
            'state' => $state,
            'redirect_uri' => $this->getRedirectUri(),
        ];

        if($codeChallenge){
            $query['code_challenge'] = $codeChallenge;
            $query['code_challenge_method'] = 'S256';
        }

        return self::AUTH_URL . '?' . http_build_query($query);
    }

    /**
     * Troca o code recebido no redirect por access_token + refresh_token.
     *
     * @param string $code Parâmetro "code" retornado na redirect_uri.
     * @param string|null $codeVerifier Obrigatório se usou PKCE.
     * @param bool $testToken Gera token de teste.
     */
    public function obterToken(string $code, ?string $codeVerifier = null, bool $testToken = false){
        $data = [
            'client_id' => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'grant_type' => GrantType::AUTHORIZATION_CODE,
            'code' => $code,
            'redirect_uri' => $this->getRedirectUri(),
            'test_token' => $testToken ? 'true' : 'false',
        ];

        if($codeVerifier){
            $data['code_verifier'] = $codeVerifier;
        }

        return $this->token($data);
    }

    /**
     * Renova o access_token usando o refresh_token.
     * O refresh_token pode ser rotacionado: sempre salve o novo retornado.
     */
    public function renovarToken(string $refreshToken){
        return $this->token([
            'client_id' => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'grant_type' => GrantType::REFRESH_TOKEN,
            'refresh_token' => $refreshToken,
        ]);
    }

    /**
     * Token da própria aplicação (sem interação do usuário).
     */
    public function tokenAplicacao(){
        return $this->token([
            'client_id' => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'grant_type' => GrantType::CLIENT_CREDENTIALS,
        ]);
    }

    /**
     * Dados da conta vinculada (usa o token definido em setToken).
     */
    public function usuario(){
        try{
            $response = $this->http->get('users/me', [
                "headers" => [
                    'Authorization' => 'Bearer ' . $this->getToken(),
                ],
            ]);

            $body = (string)$response->getBody();

            return json_decode($body);

        } catch (RequestException $ex) {

            throw MercadoPagoException::fromGuzzleException($ex);

        } catch (Exception $ex) {
            throw new MercadoPagoException($ex);
        }
    }

    protected function token(array $data){
        try{
            $response = $this->http->post('oauth/token', [
                "json" => $data,
            ]);

            $body = (string)$response->getBody();

            return json_decode($body);

        } catch (RequestException $ex) {

            throw MercadoPagoException::fromGuzzleException($ex);

        } catch (Exception $ex) {
            throw new MercadoPagoException($ex);
        }
    }

}
