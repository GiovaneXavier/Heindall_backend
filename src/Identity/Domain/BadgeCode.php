<?php

namespace Src\Identity\Domain;

final class BadgeCode
{
    private function __construct(
        public readonly EmployeeCategory $category,
        public readonly string $code,
        public readonly string $raw,
    ) {}

    public static function parse(string $badge): self
    {
        $parts = explode('.', $badge, 2);

        if (count($parts) !== 2 || empty($parts[1])) {
            throw new \InvalidArgumentException("Badge inválido: {$badge}");
        }

        return new self(
            category: EmployeeCategory::from(strtoupper($parts[0])),
            code: $parts[1],
            raw: strtoupper($badge),
        );
    }

    public function __toString(): string
    {
        return $this->raw;
    }
}
