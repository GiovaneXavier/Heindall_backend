<?php

namespace Src\AccessControl\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Src\AccessControl\Application\DTO\ValidateExitInput;
use Src\AccessControl\Application\ValidateExitUseCase;
use Src\AccessControl\Domain\ExitChannel;
use Src\AccessControl\Infrastructure\Http\Requests\LegacyValidateRequest;

class LegacyValidateController
{
    public function __construct(private readonly ValidateExitUseCase $useCase) {}

    public function __invoke(LegacyValidateRequest $request): JsonResponse
    {
        $badge = strtoupper($request->input('prefix')) . '.' . $request->input('code');

        $input = new ValidateExitInput(
            channel:       ExitChannel::LEGACY,
            employeeBadge: $badge,
            deviceId:      null,
            systemId:      null,
            timestamp:     null,
            nonce:         null,
            hmac:          null,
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
            'EMPLOYEE_NOT_FOUND' => 404,
            'EMPLOYEE_BLOCKED'   => 403,
        ];

        $status = $statusMap[$result->denialReason->value] ?? 400;

        return response()->json([
            'approved'      => false,
            'denial_reason' => $result->denialReason->value,
        ], $status);
    }
}
