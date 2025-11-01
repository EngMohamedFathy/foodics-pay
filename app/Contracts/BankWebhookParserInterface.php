<?php
namespace App\Contracts;

use App\DTO\TransactionData;

interface BankWebhookParserInterface
{
    /**
     * Parse webhook content into transaction data objects
     *
     * @param string $content
     * @return array<TransactionData>
     */
    public function parse(string $content): array;

    /**
     * Check if this parser supports the given bank type
     *
     * @param string $bankType
     * @return bool
     */
    public function supports(string $bankType): bool;
}
