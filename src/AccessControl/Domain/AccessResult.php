<?php

namespace Src\AccessControl\Domain;

final class AccessResult
{
    private function __construct(
        public readonly bool $approved,
        public readonly ?DenialReason $denialReason,
        public readonly ?string $employeeBadge,
        public readonly ?string $employeeName,
        public readonly ?string $employeePhotoUrl,
    ) {}

    public static function approved(
        string $badge,
        string $name,
        ?string $photoUrl,
    ): self {
        return new self(
            approved: true,
            denialReason: null,
            employeeBadge: $badge,
            employeeName: $name,
            employeePhotoUrl: $photoUrl,
        );
    }

    public static function denied(DenialReason $reason): self
    {
        return new self(
            approved: false,
            denialReason: $reason,
            employeeBadge: null,
            employeeName: null,
            employeePhotoUrl: null,
        );
    }
}
