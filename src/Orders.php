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
 
    public function capture($id, array $headers = []){
        $currentHeaders = [
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
        
        $currentHeaders = array_merge($currentHeaders, $headers);
        
        try{
            $response = $this->http->post(vsprintf('v1/orders/%s/capture', [
                $id
            ]), [
                "headers" => $currentHeaders,
            ]);

            $body = (string)$response->getBody();

            return json_decode($body);

        } catch (RequestException $ex) {

            throw MercadoPagoException::fromGuzzleException($ex);

        } catch (Exception $ex) {
            throw new MercadoPagoException($ex);
        }
    }
    
    public function details($id){
        $currentHeaders = [
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
        
        try{
            $response = $this->http->get(vsprintf('v1/orders/%s', [
                $id
            ]), [
                "headers" => $currentHeaders,
            ]);

            $body = (string)$response->getBody();

            return json_decode($body);

        } catch (RequestException $ex) {

            throw MercadoPagoException::fromGuzzleException($ex);

        } catch (Exception $ex) {
            throw new MercadoPagoException($ex);
        }
    }
    
    public function search(array $query = []){
        $currentHeaders = [
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
        
        try{
            $response = $this->http->get('v1/orders', [
                "headers" => $currentHeaders,
                'query' => $query,
            ]);

            $body = (string)$response->getBody();

            return json_decode($body);

        } catch (RequestException $ex) {

            throw MercadoPagoException::fromGuzzleException($ex);

        } catch (Exception $ex) {
            throw new MercadoPagoException($ex);
        }
    }
    
    public function generateCartToken(array $data) {
        if(!$this->publicKey){
            throw MercadoPagoException::fromObjectMessage("Informe a publicKey para gerar o token do cartão", 404);
        }
        
        try{
            $response = $this->http->post('v1/card_tokens', [
                'query' => [
                    'public_key' => $this->publicKey,
                ],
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
