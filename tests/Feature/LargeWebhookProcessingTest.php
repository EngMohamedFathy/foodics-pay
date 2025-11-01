<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LargeWebhookProcessingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Disable queue for synchronous processing to measure real performance
        //Queue::fake();
    }

    public function test_process_1000_transactions_via_api(): void
    {
        $bankType = 'foodics';
        $transactionCount = 1000;

        // Generate realistic webhook content with 1000 transactions
        $content = $this->generateLargeWebhookContent($transactionCount);

        $startTime = microtime(true);

        // Make actual API request
        $response = $this->postJson("/api/v1/webhook/{$bankType}", [
            'content' => $content
        ]);

        $endTime = microtime(true);
        $processingTime = $endTime - $startTime;

        // Assert response
        $response->assertStatus(202)
            ->assertJsonStructure([
                'message',
                'status',
            ]);

        // Assert processing time is reasonable
        $this->assertLessThan(5.0, $processingTime,
            "Processing 1000 transactions via API took too long: {$processingTime} seconds"
        );

        // Verify jobs were dispatched
        //Queue::assertCount($transactionCount);

        Log::info('API Performance Test Results', [
            'transactions' => $transactionCount,
            'processing_time' => round($processingTime, 3) . 's',
            'transactions_per_second' => round($transactionCount / $processingTime, 2),
            'memory_usage' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . 'MB'
        ]);
    }

    private function generateLargeWebhookContent(int $count): string
    {
        $lines = [];

        for ($i = 0; $i < $count; $i++) {
            $date = now()->format('Ymd');
            $amount = number_format(rand(100, 10000) / 100, 2, ',', '');
            $reference = $date . '9000' . str_pad($i, 8, '0', STR_PAD_LEFT);
            $internalRef = 'INTREF_' . strtoupper(bin2hex(random_bytes(8)));

            $lines[] = "{$date}{$amount}#{$reference}#note/Transaction {$i} internal_reference/{$internalRef}";
        }

        return implode("\n", $lines);
    }
}
