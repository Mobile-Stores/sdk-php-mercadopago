<?php

namespace MercadoPago\Enum;

class OrderStatusDetail {
    const CREATED = 'created';
    const ACCREDITED = 'accredited';
    const IN_PROCESS = 'in_process';
    const IN_REVIEW = 'in_review';
    const WAITING_PAYMENT = 'waiting_payment';
    const WAITING_CAPTURE = 'waiting_capture';
    const WAITING_RETRY = 'waiting_retry';
    const WAITING_TRANSFER = 'waiting_transfer';
    const PENDING_REVIEW_MANUAL = 'pending_review_manual';
    const PARTIALLY_REFUNDED = 'partially_refunded';
    const REFUNDED = 'refunded';
    const CANCELED_BY_API = 'canceled_by_api';
    const INSUFFICIENT_AMOUNT = 'insufficient_amount';
    const BAD_FILLED_CARD_DATA = 'bad_filled_card_data';
    const HIGH_RISK = 'high_risk';
    const REJECTED_BY_ISSUER = 'rejected_by_issuer';
    const PROCESSING_ERROR = 'processing_error';

    public static function description(string $detail): string{
        switch ($detail) {
            case self::CREATED:
                return 'Criado com sucesso.';

            case self::ACCREDITED:
                return 'Pagamento creditado.';

            case self::IN_PROCESS:
                return 'Pagamento em processamento.';

            case self::IN_REVIEW:
                return 'Pagamento em análise.';

            case self::WAITING_PAYMENT:
                return 'Aguardando pagamento.';

            case self::WAITING_CAPTURE:
                return 'Aguardando captura.';

            case self::WAITING_RETRY:
                return 'Aguardando nova tentativa de cobrança.';

            case self::WAITING_TRANSFER:
                return 'Aguardando transferência.';

            case self::PENDING_REVIEW_MANUAL:
                return 'Aguardando análise manual.';

            case self::PARTIALLY_REFUNDED:
                return 'Pagamento parcialmente reembolsado.';

            case self::REFUNDED:
                return 'Pagamento reembolsado.';

            case self::CANCELED_BY_API:
                return 'Cancelado pela API.';

            case self::INSUFFICIENT_AMOUNT:
                return 'Valor ou saldo insuficiente.';

            case self::BAD_FILLED_CARD_DATA:
                return 'Dados do cartão inválidos.';

            case self::HIGH_RISK:
                return 'Transação recusada por risco de fraude.';

            case self::REJECTED_BY_ISSUER:
                return 'Transação recusada pelo emissor.';

            case self::PROCESSING_ERROR:
                return 'Erro durante o processamento.';
        }

        return 'Não definido.';
    }
}
