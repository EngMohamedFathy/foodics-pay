<?php
namespace App\Parsers;

use App\Contracts\BankWebhookParserInterface;
use App\DTO\TransactionData;
use App\Exceptions\BankParserException;
use Carbon\Carbon;

class FoodicsBankParser implements BankWebhookParserInterface
{
    private const BANK_TYPE = 'foodics';

    public function supports(string $bankType): bool
    {
        return strtolower($bankType) === self::BANK_TYPE;
    }

    /**
     * @throws BankParserException
     */
    public function parse(string $content): array
    {
        $lines = array_filter(explode("\n", trim($content)));
        $transactions = [];

        foreach ($lines as $line) {
            $transactions[] = $this->parseLine(trim($line));
        }

        return $transactions;
    }

    /**
     * @throws BankParserException
     */
    private function parseLine(string $line): TransactionData
    {
        // Format: Date, Amount, "#", Reference, "#", Key-value pairs
        // Example: 20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81

        $parts = explode('#', $line, 3);

        if (count($parts) < 3) {
            throw BankParserException::forInvalidFormat($line);
        }

        $dateAmountPart = $parts[0];
        $reference = $parts[1];
        $metadataPart = $parts[2] ?? '';

        // extract date and amount
        if (!preg_match('/^(\d{8})(\d+,\d{2})$/', $dateAmountPart, $matches)) {
            throw new BankParserException("Invalid date/amount format: {$dateAmountPart}");
        }

        $date = Carbon::createFromFormat('Ymd', $matches[1]);
        $amount = (float) str_replace(',', '.', $matches[2]);

        // parse metadata key-value pairs
        $metadata = $this->parseMetadata($metadataPart);

        // generate checksum
        $checksum = $this->generateChecksum($reference, $amount, $date);

        return new TransactionData(
            reference: $reference,
            amount: $amount,
            date: $date,
            bankType: self::BANK_TYPE,
            metadata: $metadata,
            checksum: $checksum,
        );
    }

    private function parseMetadata(string $metadataPart): array
    {
        $metadata = [];
        $pairs = array_filter(explode(' ', $metadataPart));

        foreach ($pairs as $pair) {
            $keyValue = explode('/', $pair, 2);
            if (count($keyValue) === 2) {
                $metadata[trim($keyValue[0])] = trim($keyValue[1]);
            }
        }

        return $metadata;
    }

    private function generateChecksum(string $reference, float $amount, Carbon $date): string
    {
        return md5(self::BANK_TYPE . $reference . $amount . $date->format('Ymd'));
    }
}
