<?php
namespace Tests\Unit\Builders;

use App\Builders\PaymentXmlBuilder;
use App\DTO\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use Tests\TestCase;

class PaymentXmlBuilderTest extends TestCase
{
    private PaymentXmlBuilder $builder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->builder = new PaymentXmlBuilder();
    }

    public function test_generate_xml_with_required_fields(): void
    {
        $paymentData = new PaymentRequestData(
            reference: 'test-ref-123',
            date: '2025-02-25 06:33:00+03',
            amount: 177.39,
            currency: 'SAR',
            senderAccountNumber: 'SA6980000204608016212908',
            receiverBankCode: 'FDCSSARI',
            receiverAccountNumber: 'SA6980000204608016211111',
            beneficiaryName: 'Jane Doe'
        );

        $xml = $this->builder->build($paymentData);

        $this->assertStringContainsString('<Reference>test-ref-123</Reference>', $xml);
        $this->assertStringContainsString('<Amount>177.39</Amount>', $xml);
        $this->assertStringContainsString('<Currency>SAR</Currency>', $xml);
        $this->assertStringNotContainsString('<PaymentType>', $xml); // Should not include when 99
        $this->assertStringNotContainsString('<ChargeDetails>', $xml); // Should not include when SHA
    }

    public function test_generate_xml_with_optional_fields(): void
    {
        $paymentData = new PaymentRequestData(
            reference: 'test-ref-123',
            date: '2025-02-25 06:33:00+03',
            amount: 177.39,
            currency: 'SAR',
            senderAccountNumber: 'SA6980000204608016212908',
            receiverBankCode: 'FDCSSARI',
            receiverAccountNumber: 'SA6980000204608016211111',
            beneficiaryName: 'Jane Doe',
            notes: ['Note 1', 'Note 2'],
            paymentType: PaymentType::URGENT,
            chargeDetails: ChargeDetails::OUR
        );

        $xml = $this->builder->build($paymentData);

        $this->assertStringContainsString('<PaymentType>421</PaymentType>', $xml);
        $this->assertStringContainsString('<ChargeDetails>OUR</ChargeDetails>', $xml);
        $this->assertStringContainsString('<Note>Note 1</Note>', $xml);
        $this->assertStringContainsString('<Note>Note 2</Note>', $xml);
    }
}
