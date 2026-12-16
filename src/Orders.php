<?php

namespace MercadoPago;

use Exception;
use GuzzleHttp\Exception\RequestException;
use MercadoPago\Core\MercadoPagoController;
use MercadoPago\Exceptions\MercadoPagoException;

class Orders extends MercadoPagoController{
    
    public function create(array $data, array $headers = []){
        $currentHeaders = [
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
        
        $currentHeaders = array_merge($currentHeaders, $headers);
        
        try{
            $response = $this->http->post('v1/orders', [
                "headers" => $currentHeaders,
                'json' => $data,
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
