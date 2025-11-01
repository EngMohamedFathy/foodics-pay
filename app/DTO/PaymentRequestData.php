<?php
namespace App\DTO;

use App\Enums\ChargeDetails;
use App\Enums\PaymentType;

class PaymentRequestData
{
    public function __construct(
        public readonly string $reference,
        public readonly string $date,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $senderAccountNumber,
        public readonly string $receiverBankCode,
        public readonly string $receiverAccountNumber,
        public readonly string $beneficiaryName,
        public readonly array $notes = [],
        public readonly ?PaymentType $paymentType = null,
        public readonly ?ChargeDetails $chargeDetails = null,
    ) {}
}
