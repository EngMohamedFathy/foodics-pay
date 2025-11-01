<?php

namespace App\Traits\Core;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait ApiResponseTrait
{
    // Response Status Code
    const STATUS_OKAY = 200;
    const STATUS_CREATED = 201;
    const STATUS_ACCEPTED = 202;
    const STATUS_NON_AUTHORIZE = 203;
    const STATUS_NO_CONTENT = 204;
    const STATUS_RESET_CONTENT = 205;
    const STATUS_FOUND = 302;
    const STATUS_BAD_REQUEST = 400;
    const STATUS_UNAUTHORIZED = 401;
    const STATUS_FORBIDDEN = 403;
    const STATUS_NOT_FOUND = 404;
    const STATUS_METHOD_NOT_ALLOWED = 405;
    const STATUS_NOT_ACCEPTABLE = 406;
    const STATUS_CONFLICT = 409;
    const STATUS_LENGTH_REQUIRED = 411;
    const STATUS_PRECONDITION_FAILED = 412;
    const STATUS_UNSUPPORTED_MEDIA_TYPE = 415;
    const STATUS_UNPROCESSABLE_ENTITY = 422;
    const STATUS_SERVER_ERROR = 500;
    const STATUS_NOT_IMPLEMENTED = 501;

    public const SUCCESS = true;
    public const FAILED = false;

    public function _sendResponse(bool $success = true, int $status_code = self::STATUS_OKAY, string $message = '', $data = []): JsonResponse
    {
        if ($success) {
            $response = [
                'message' => $message,
                'status' => $status_code,
                'data' => $data
            ];
        } else {
            $response = [
                'message' => $message,
                'status' => $status_code,
                'errors' => $data
            ];
        }
        return response()->json($response, $status_code);
    }
}
