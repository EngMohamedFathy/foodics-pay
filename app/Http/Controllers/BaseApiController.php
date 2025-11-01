<?php

namespace App\Http\Controllers;

use App\Traits\Core\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class BaseApiController extends Controller
{
    use ApiResponseTrait;

    public function responseSuccess(string $message = 'messages.success', $data = [], int $statusCode = self::STATUS_OKAY) :JsonResponse
    {
        return self::_sendResponse(true, $statusCode, __($message), $data);
    }

    public function responseError(string $message = 'messages.error', $errors = [], int $statusCode = self::STATUS_BAD_REQUEST) :JsonResponse
    {
        return self::_sendResponse(false, $statusCode, __($message), $errors);
    }

}
