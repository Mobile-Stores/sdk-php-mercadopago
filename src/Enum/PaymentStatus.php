<?php

namespace MercadoPago\Enum;

class PaymentStatus {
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
                return 'Transação criada.';

            case self::PROCESSED:
                return 'Pagamento aprovado e processado.';

            case self::ACTION_REQUIRED:
                return 'Aguardando ação do pagador ou integrador.';

            case self::PROCESSING:
                return 'Pagamento em processamento.';

            case self::FAILED:
                return 'Pagamento recusado ou com falha.';

            case self::CANCELED:
                return 'Pagamento cancelado.';

            case self::REFUNDED:
                return 'Pagamento reembolsado.';

            case self::CHARGED_BACK:
                return 'Pagamento contestado (chargeback).';
        }

        return 'Não definido.';
    }
}
