<?php
namespace App\Exceptions;

use Exception;

class PaymentXmlException extends Exception
{
    protected $message = 'Failed to generate payment XML';

    public function __construct(
        string $message = null,
        int $code = 0,
        Exception $previous = null
    ) {
        parent::__construct($message ?? $this->message, $code, $previous);
    }

    public static function forInvalidData(string $field): self
    {
        return new self("Invalid payment data for field: {$field}");
    }

    public static function forXmlGeneration(string $error): self
    {
        return new self("XML generation failed: {$error}");
    }
}
