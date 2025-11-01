<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\WebhookRequest;
use App\Services\WebhookProcessingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class WebhookController extends BaseApiController
{
    public function __construct(
        private readonly WebhookProcessingService $webhookService
    ) {}

    public function handleWebhook(WebhookRequest $request, string $bankType): JsonResponse
    {
        try {
            $webhookLog = $this->webhookService->processWebhook(
                $bankType,
                $request->validated('content')
            );

            return $this->responseSuccess('Webhook received and processing started',[
                'webhook_id' => $webhookLog->id,
                'status' => $webhookLog->status,
            ], self::STATUS_ACCEPTED);

        } catch (\Exception $e) {
            Log::error('Webhook processing failed', [
                'bank_type' => $bankType,
                'error' => $e->getMessage()
            ]);

            return $this->responseError('Failed to process webhook',[
                'details' => $e->getMessage(),
            ], self::STATUS_UNPROCESSABLE_ENTITY);
        }
    }
}
