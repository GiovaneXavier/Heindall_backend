<?php

namespace Src\AuditLog\Domain;

final class AccessEvent
{
    public function __construct(
        public readonly ?int    $externalId,
        public readonly string  $readerDeviceId,
        public readonly ?string $employeeBadge,
        public readonly ?string $employeeName,
        public readonly string  $channel,
        public readonly string  $result,
        public readonly ?string $denialReason,
        public readonly string  $occurredAt,
    ) {}
}
