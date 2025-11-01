<?php
namespace App\Exceptions;

use Exception;

class BankParserException extends Exception
{
    protected $message = 'Failed to parse bank webhook content';

    public function __construct(
        string $message = null,
        int $code = 0,
        Exception $previous = null
    ) {
        parent::__construct($message ?? $this->message, $code, $previous);
    }

    public static function forInvalidFormat(string $line): self
    {
        return new self("Invalid bank format for line: {$line}");
    }

    public static function forUnsupportedBank(string $bankType): self
    {
        return new self("Unsupported bank type: {$bankType}");
    }
}
