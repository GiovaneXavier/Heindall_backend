<?php

namespace Src\AccessControl\Application\DTO;

use Src\AccessControl\Domain\ExitChannel;

final class ValidateExitInput
{
    public function __construct(
        public readonly ExitChannel $channel,
        public readonly string $employeeBadge,
        public readonly ?string $deviceId,
        public readonly ?string $systemId,
        public readonly ?string $timestamp,
        public readonly ?string $nonce,
        public readonly ?string $hmac,
    ) {}
}
