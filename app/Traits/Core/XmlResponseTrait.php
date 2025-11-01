<?php

namespace App\Traits\Core;


use Illuminate\Http\Response;

trait XmlResponseTrait
{
    public function responseSuccessXml(string $xml): Response
    {
        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function responseErrorXml(string $errorMessage): Response
    {
        $xml = '<?xml version="1.0" encoding="utf-8"?>
            <Error>
                <Message>' . htmlspecialchars($errorMessage, ENT_XML1, 'UTF-8') . '</Message>
                <Timestamp>' . now()->toISOString() . '</Timestamp>
            </Error>';

        return response($xml, 422)
            ->header('Content-Type', 'application/xml');
    }
}
