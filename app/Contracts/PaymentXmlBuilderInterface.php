<?php
namespace App\Contracts;

use App\DTO\PaymentRequestData;

interface PaymentXmlBuilderInterface
{
    public function build(PaymentRequestData $paymentData): string;
}
