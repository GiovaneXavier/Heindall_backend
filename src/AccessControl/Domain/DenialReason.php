<?php

namespace Src\AccessControl\Domain;

enum DenialReason: string
{
    case DEVICE_NOT_WHITELISTED = 'DEVICE_NOT_WHITELISTED';
    case EMPLOYEE_NOT_FOUND     = 'EMPLOYEE_NOT_FOUND';
    case NONCE_REPLAY           = 'NONCE_REPLAY';
    case INVALID_HMAC           = 'INVALID_HMAC';
    case EMPLOYEE_BLOCKED       = 'EMPLOYEE_BLOCKED';
    case TIMESTAMP_OUT_OF_RANGE = 'TIMESTAMP_OUT_OF_RANGE';
}
