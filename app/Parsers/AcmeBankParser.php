<?php
namespace App\Parsers;

use App\Contracts\BankWebhookParserInterface;
use App\DTO\TransactionData;
use App\Exceptions\BankParserException;
use Carbon\Carbon;

class AcmeBankParser implements BankWebhookParserInterface
{
    private const BANK_TYPE = 'acme';

    public function supports(string $bankType): bool
    {
        return strtolower($bankType) === self::BANK_TYPE;
    }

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
        // Format: Amount, "//", Reference, "//", Date
        // Example: 156,50//202506159000001//20250615

        $parts = explode('//', $line);

        if (count($parts) < 3) {
            throw BankParserException::forInvalidFormat($line);
        }

        $amountStr = $parts[0];
        $reference = $parts[1];
        $dateStr = $parts[2];

        $amount = (float) str_replace(',', '.', $amountStr);
        $date = Carbon::createFromFormat('Ymd', $dateStr);

        if (!$date) {
            throw new BankParserException("Invalid date format: {$dateStr}");
        }

        $checksum = $this->generateChecksum($reference, $amount, $date);

        return new TransactionData(
            reference: $reference,
            amount: $amount,
            date: $date,
            bankType: self::BANK_TYPE,
            metadata: [],
            checksum: $checksum
        );
    }

    private function generateChecksum(string $reference, float $amount, Carbon $date): string
    {
        return md5(self::BANK_TYPE . $reference . $amount . $date->format('Ymd'));
    }
}
