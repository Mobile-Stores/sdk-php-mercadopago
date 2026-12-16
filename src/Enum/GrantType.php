<?php

namespace MercadoPagoWebflix\Enum;

class GrantType {
    const AUTHORIZATION_CODE = 'authorization_code';
    const REFRESH_TOKEN = 'refresh_token';
    const CLIENT_CREDENTIALS = 'client_credentials';

    public static function description(string $grantType): string
    {
        switch ($grantType) {
            case self::AUTHORIZATION_CODE:
                return 'Código de autorização (em nome do vendedor).';

            case self::REFRESH_TOKEN:
                return 'Renovação de Access Token.';

            case self::CLIENT_CREDENTIALS:
                return 'Credenciais da própria aplicação.';
        }

        return 'Não definido.';
    }
}
