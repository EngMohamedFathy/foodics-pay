<?php
namespace App\Builders;

use App\Contracts\PaymentXmlBuilderInterface;
use App\DTO\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use DOMDocument;

class PaymentXmlBuilder implements PaymentXmlBuilderInterface
{
    public function build(PaymentRequestData $paymentData): string
    {
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;

        $root = $dom->createElement('PaymentRequestMessage');
        $dom->appendChild($root);

        // TransferInfo section
        $transferInfo = $dom->createElement('TransferInfo');
        $root->appendChild($transferInfo);

        $this->appendElement($dom, $transferInfo, 'Reference', $paymentData->reference);
        $this->appendElement($dom, $transferInfo, 'Date', $paymentData->date);
        $this->appendElement($dom, $transferInfo, 'Amount', number_format($paymentData->amount, 2, '.', ''));
        $this->appendElement($dom, $transferInfo, 'Currency', $paymentData->currency);

        // SenderInfo section
        $senderInfo = $dom->createElement('SenderInfo');
        $root->appendChild($senderInfo);
        $this->appendElement($dom, $senderInfo, 'AccountNumber', $paymentData->senderAccountNumber);

        // ReceiverInfo section
        $receiverInfo = $dom->createElement('ReceiverInfo');
        $root->appendChild($receiverInfo);
        $this->appendElement($dom, $receiverInfo, 'BankCode', $paymentData->receiverBankCode);
        $this->appendElement($dom, $receiverInfo, 'AccountNumber', $paymentData->receiverAccountNumber);
        $this->appendElement($dom, $receiverInfo, 'BeneficiaryName', $paymentData->beneficiaryName);

        // Notes section - optional
        if (!empty($paymentData->notes)) {
            $notesElement = $dom->createElement('Notes');
            $root->appendChild($notesElement);

            foreach ($paymentData->notes as $note) {
                $this->appendElement($dom, $notesElement, 'Note', $note);
            }
        }

        // PaymentType - optional - not 99
        if ($paymentData->paymentType && $paymentData->paymentType->value !== PaymentType::STANDARD) {
            $this->appendElement($dom, $root, 'PaymentType', $paymentData->paymentType->value);
        }

        // ChargeDetails - optional - not SHA
        if ($paymentData->chargeDetails && $paymentData->chargeDetails->value !== ChargeDetails::SHA) {
            $this->appendElement($dom, $root, 'ChargeDetails', $paymentData->chargeDetails->value);
        }

        return $dom->saveXML();
    }

    private function appendElement(DOMDocument $dom, \DOMElement $parent, string $name, string $value): void
    {
        $element = $dom->createElement($name, htmlspecialchars($value, ENT_XML1, 'UTF-8'));
        $parent->appendChild($element);
    }
}
