<?php
namespace App\Services;

use App\Contracts\BankWebhookParserInterface;
use App\Events\WebhookReceived;
use App\Exceptions\BankParserException;
use App\Jobs\ProcessWebhookTransaction;
use App\Models\WebhookLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class WebhookProcessingService
{
    public function __construct(
        private Collection $parsers
    ) {}

    public function processWebhook(string $bankType, string $content): WebhookLog
    {
        return DB::transaction(function () use ($bankType, $content) {
            $webhookLog = WebhookLog::create([
                'bank_type' => $bankType,
                'payload' => $content,
                'status' => WebhookLog::STATUS_PROCESSING,
            ]);

            try {
                $parser = $this->getParser($bankType);
                $transactions = $parser->parse($content);

                // loop on transactions and process them line by line
                foreach ($transactions as $transaction) {
                    $transaction->webhookLogId = $webhookLog->id;
                    ProcessWebhookTransaction::dispatch($transaction);
                }

                $webhookLog->update([
                    'status' => WebhookLog::STATUS_QUEUED,
                    'processed_count' => count($transactions),
                ]);

                // fire event for real-time processing
                event(new WebhookReceived($bankType, $content, count($transactions)));

                return $webhookLog;

            } catch (\Exception $e) {
                $webhookLog->update([
                    'status' => WebhookLog::STATUS_FAILED,
                    'error_message' => $e->getMessage(),
                ]);

                throw $e;
            }
        });
    }

    /**
     * @throws BankParserException
     */
    private function getParser(string $bankType): BankWebhookParserInterface
    {
        $parser = $this->parsers->first(fn ($parser) => $parser->supports($bankType));

        if (!$parser) {
            throw BankParserException::forUnsupportedBank($bankType);
        }

        return $parser;
    }
}
