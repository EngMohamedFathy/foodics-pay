<?php
namespace App\DTO;

use Carbon\Carbon;

class TransactionData
{
    public function __construct(
        public readonly string $reference,
        public readonly float $amount,
        public readonly Carbon $date,
        public readonly string $bankType,
        public readonly array $metadata,
        public readonly string $checksum,
        public int $webhookLogId = 0,
    ) {}

    public function toArray(): array
    {
        return [
            'reference' => $this->reference,
            'amount' => $this->amount,
            'transaction_date' => $this->date,
            'bank_type' => $this->bankType,
            'metadata' => $this->metadata,
            'checksum' => $this->checksum,
            'webhook_log_id' => $this->webhookLogId,
        ];
    }
}
