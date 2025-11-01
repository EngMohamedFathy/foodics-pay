<?php
namespace App\Jobs;

use App\DTO\TransactionData;
use App\Models\Client;
use App\Models\Transaction;
use App\Models\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessWebhookTransaction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    public function __construct(public readonly TransactionData $transactionData)
    {
        // Set the queue based on bank type from config
        $bankType = $this->transactionData->bankType;
        $queue = config("webhook.banks.{$bankType}.queue", 'default');
        $this->onQueue($queue);
    }

    public function handle(): void
    {
        try {
            DB::transaction(function () {
                // check for duplicate transaction using checksum
                $existingTransaction = Transaction::where('checksum', $this->transactionData->checksum)->first();

                if ($existingTransaction) {
                    Log::warning('Duplicate transaction skipped', [
                        'reference' => $this->transactionData->reference,
                        'checksum' => $this->transactionData->checksum,
                        'date' => $this->transactionData->date->toISOString(),
                        'bank_type' => $this->transactionData->bankType,
                    ]);

                    // increment duplicate count
                    WebhookLog::whereId($this->transactionData->webhookLogId)->increment('duplicate_count');
                    return;
                }

                // I don`t have logic to find the client,so I'm using a simple approach
                $client = $this->findOrCreateClient();

                // create transaction
                $transaction = Transaction::create(
                    array_merge($this->transactionData->toArray(), ['client_id' => $client->id])
                );

                // update client balance
                $client->increment('balance', $this->transactionData->amount);

                Log::info('Transaction processed successfully', [
                    'transaction_id' => $transaction->id,
                    'client_id' => $client->id,
                    'amount' => $this->transactionData->amount
                ]);
            });

        } catch (\Exception $e) {
            Log::error('Failed to process transaction', [
                'reference' => $this->transactionData->reference,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * For Test Only,
     * I don`t have logic to match transactions to clients
     * @return Client
     */
    private function findOrCreateClient(): Client
    {
        return Client::firstOrCreate(
            ['account_number' => 'DEFAULT_ACCOUNT'],
            [
                'name' => 'Default Client',
                'email' => 'default@mail.com',
                'balance' => 0,
            ]
        );
    }
}
