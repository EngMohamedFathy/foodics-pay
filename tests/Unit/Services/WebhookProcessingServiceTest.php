<?php
namespace Tests\Unit\Services;

use App\Contracts\BankWebhookParserInterface;
use App\DTO\TransactionData;
use App\Services\WebhookProcessingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class WebhookProcessingServiceTest extends TestCase
{
    use RefreshDatabase;

    private WebhookProcessingService $service;
    private BankWebhookParserInterface $mockParser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mockParser = $this->createMock(BankWebhookParserInterface::class);
        $this->service = new WebhookProcessingService(new Collection([$this->mockParser]));
    }

    public function test_process_webhook_successfully(): void
    {
        $bankType = 'foodics';
        $content = "20250615156,50#202506159000001#note/debt payment";

        $transactionData = new TransactionData(
            reference: '202506159000001',
            amount: 156.50,
            date: Carbon::create(2025, 6, 15),
            bankType: 'foodics',
            metadata: ['note' => 'debt payment'],
            checksum: 'checksum123'
        );

        $this->mockParser->method('supports')
            ->with($bankType)
            ->willReturn(true);

        $this->mockParser->method('parse')
            ->with($content)
            ->willReturn([$transactionData]);

        $webhookLog = $this->service->processWebhook($bankType, $content);

        $this->assertEquals('queued', $webhookLog->status);
        $this->assertEquals(1, $webhookLog->processed_count);
        $this->assertEquals($bankType, $webhookLog->bank_type);
    }
}
