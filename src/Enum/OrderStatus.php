<?php

namespace MercadoPago\Enum;

class OrderStatus {
    const CREATED = 'created';
    const PROCESSED = 'processed';
    const ACTION_REQUIRED = 'action_required';
    const PROCESSING = 'processing';
    const FAILED = 'failed';
    const CANCELED = 'canceled';
    const REFUNDED = 'refunded';
    const CHARGED_BACK = 'charged_back';

    public static function description(string $status): string{
        switch ($status) {
            case self::CREATED:
                return 'Pedido criado.';

            case self::PROCESSED:
                return 'Pedido processado com sucesso.';

            case self::ACTION_REQUIRED:
                return 'Aguardando ação para concluir o pagamento.';

            case self::PROCESSING:
                return 'Pagamento em processamento.';

            case self::FAILED:
                return 'Falha no processamento do pagamento.';

            case self::CANCELED:
                return 'Pedido cancelado.';

            case self::REFUNDED:
                return 'Pagamento reembolsado.';

            case self::CHARGED_BACK:
                return 'Pagamento contestado (chargeback).';
        }

        return 'Não definido.';
    }
}
