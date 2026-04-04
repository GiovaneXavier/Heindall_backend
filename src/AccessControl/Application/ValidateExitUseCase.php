<?php

namespace Src\AccessControl\Application;

use Src\AccessControl\Application\DTO\ValidateExitInput;
use Src\AccessControl\Domain\AccessResult;
use Src\AccessControl\Domain\DenialReason;
use Src\AccessControl\Domain\ExitChannel;
use Src\AccessControl\Domain\Ports\CredentialPort;
use Src\AccessControl\Domain\Ports\IdentityPort;

final class ValidateExitUseCase
{
    private const TIMESTAMP_WINDOW_SECONDS = 30;

    public function __construct(
        private readonly IdentityPort   $identity,
        private readonly CredentialPort $credential,
    ) {}

    public function execute(ValidateExitInput $input): AccessResult
    {
        // Canal NFC/QR requer verificações de credencial
        if ($input->channel !== ExitChannel::LEGACY) {
            // 1. Verificar janela temporal (±30s)
            if (!$this->isTimestampValid($input->timestamp)) {
                return AccessResult::denied(DenialReason::TIMESTAMP_OUT_OF_RANGE);
            }

            // 2. Verificar HMAC
            if (!$this->credential->verifyHmac(
                $input->deviceId,
                $input->employeeBadge,
                $input->systemId,
                $input->timestamp,
                $input->nonce,
                $input->hmac,
            )) {
                return AccessResult::denied(DenialReason::INVALID_HMAC);
            }

            // 3. Verificar nonce (anti-replay)
            if ($this->credential->isNonceReplay($input->nonce, $input->deviceId)) {
                return AccessResult::denied(DenialReason::NONCE_REPLAY);
            }

            // 4. Verificar device na whitelist
            if (!$this->credential->isDeviceWhitelisted($input->deviceId)) {
                return AccessResult::denied(DenialReason::DEVICE_NOT_WHITELISTED);
            }
        }

        // 5. Buscar funcionário
        $employee = $this->identity->findEmployee($input->employeeBadge);
        if (!$employee) {
            return AccessResult::denied(DenialReason::EMPLOYEE_NOT_FOUND);
        }

        // 6. Verificar bloqueio manual
        if ($this->identity->isBlocked($input->employeeBadge)) {
            return AccessResult::denied(DenialReason::EMPLOYEE_BLOCKED);
        }

        // 7. Gravar nonce (somente canal novo, após todas as validações)
        if ($input->channel !== ExitChannel::LEGACY) {
            $this->credential->storeNonce($input->nonce, $input->deviceId);
        }

        return AccessResult::approved(
            badge:    $employee->badge,
            name:     $employee->name,
            photoUrl: $employee->photoUrl,
        );
    }

    private function isTimestampValid(?string $timestamp): bool
    {
        if (!$timestamp || !ctype_digit($timestamp)) {
            return false;
        }

        $diff = abs(time() - (int) $timestamp);
        return $diff <= self::TIMESTAMP_WINDOW_SECONDS;
    }
}
