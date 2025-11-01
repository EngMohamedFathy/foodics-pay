<?php
namespace App\Services;

use App\Builders\PaymentXmlBuilder;
use App\DTO\PaymentRequestData;

readonly class PaymentXmlService
{
    public function __construct(
        private PaymentXmlBuilder $xmlBuilder
    ) {}

    public function generatePaymentXml(PaymentRequestData $paymentData): string
    {
        return $this->xmlBuilder->build($paymentData);
    }
}
