<?php

namespace Src\AccessControl\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Src\AccessControl\Application\DTO\ValidateExitInput;
use Src\AccessControl\Application\ValidateExitUseCase;
use Src\AccessControl\Domain\ExitChannel;
use Src\AccessControl\Infrastructure\Http\Requests\ValidateRequest;

class ValidateController
{
    public function __construct(private readonly ValidateExitUseCase $useCase) {}

    public function __invoke(ValidateRequest $request): JsonResponse
    {
        $channel = match ($request->input('channel', 'NFC')) {
            'QR'    => ExitChannel::QR,
            default => ExitChannel::NFC,
        };

        $input = new ValidateExitInput(
            channel:       $channel,
            employeeBadge: $request->input('employee_id'),
            deviceId:      $request->input('device_id'),
            systemId:      $request->input('system_id'),
            timestamp:     (string) $request->input('timestamp'),
            nonce:         $request->input('nonce'),
            hmac:          $request->input('hmac'),
        );

        $result = $this->useCase->execute($input);

        if ($result->approved) {
            return response()->json([
                'approved' => true,
                'employee' => [
                    'id'        => $result->employeeBadge,
                    'name'      => $result->employeeName,
                    'photo_url' => $result->employeePhotoUrl,
                ],
            ]);
        }

        $statusMap = [
            'DEVICE_NOT_WHITELISTED' => 403,
            'NONCE_REPLAY'           => 409,
            'EMPLOYEE_NOT_FOUND'     => 404,
            'INVALID_HMAC'           => 401,
            'EMPLOYEE_BLOCKED'       => 403,
            'TIMESTAMP_OUT_OF_RANGE' => 401,
        ];

        $status = $statusMap[$result->denialReason->value] ?? 400;

        return response()->json([
            'approved'      => false,
            'denial_reason' => $result->denialReason->value,
        ], $status);
    }
}
