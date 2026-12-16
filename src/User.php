<?php

namespace MercadoPago;

use Exception;
use GuzzleHttp\Exception\RequestException;
use MercadoPago\Core\MercadoPagoController;
use MercadoPago\Exceptions\MercadoPagoException;

class User extends MercadoPagoController{
    
    /**
     * Dados da conta vinculada (usa o token definido em setToken).
     */
    public function details(){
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
    
}
