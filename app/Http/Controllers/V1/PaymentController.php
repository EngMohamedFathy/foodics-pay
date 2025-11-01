<?php

namespace App\Http\Controllers\V1;

use App\DTO\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use App\Http\Controllers\BaseApiController;
use App\Http\Requests\GeneratePaymentRequest;
use App\Services\PaymentXmlService;
use App\Traits\Core\XmlResponseTrait;
use Illuminate\Http\Response;

class PaymentController extends BaseApiController
{
    use XmlResponseTrait;

    public function __construct(
        private readonly PaymentXmlService $paymentService
    ) {}

    public function generatePaymentXml(GeneratePaymentRequest $request): Response
    {
        $validated = $request->validated();
        try {
            $paymentData = new PaymentRequestData(
                reference: $validated['reference'],
                date: $validated['date'],
                amount: (float) $validated['amount'],
                currency: strtoupper($validated['currency']),
                senderAccountNumber: $validated['sender_account_number'],
                receiverBankCode: $validated['receiver_bank_code'],
                receiverAccountNumber: $validated['receiver_account_number'],
                beneficiaryName: $validated['beneficiary_name'],
                notes: $validated['notes'] ?? [],
                paymentType: PaymentType::fromValue($validated['payment_type'] ?? null),
                chargeDetails: ChargeDetails::fromValue($validated['charge_details'] ?? null),
            );

            $xml = $this->paymentService->generatePaymentXml($paymentData);

            // XML response with proper headers
            return $this->responseSuccessXml($xml);


        } catch (\Exception $e) {
            // XML error response
            return $this->responseSuccessXml($e->getMessage());
        }
    }


}
