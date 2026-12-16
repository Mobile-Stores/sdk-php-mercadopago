<?php

namespace MercadoPagoWebflix\Exceptions;

use Exception;
use GuzzleHttp\Exception\RequestException;

class MercadoPagoException extends Exception{

    public function __construct(Exception $ex) {
        $message = $ex->getMessage() . ' <> ' . $ex->getTraceAsString();
        parent::__construct($message, $ex->getCode(), $ex->getPrevious());
    }

    public static function fromObjectMessage($message, $code, $previous = null){

        if(is_array($message)){

            $newMessageString = [];

            foreach($message as $error){
                $newMessageString[] =  $error;
            }

            return new MercadoPagoException( new Exception(implode("\n", $newMessageString), $code, $previous) );
        }

        if(is_string($message)){

            return new MercadoPagoException( new Exception($message, $code, $previous) );

        }

    }

    public static function fromGuzzleException(RequestException $ex){
        $body = $ex->getResponse() ? (string)$ex->getResponse()->getBody() : $ex->getMessage();
        $responseBody = '['.get_class($ex).'] Body: ' . $body;
        return new MercadoPagoException( new Exception($responseBody, $ex->getCode(), $ex->getPrevious()) );
    }

}
