<?php

namespace Src\AccessControl\Domain;

enum ExitChannel: string
{
    case NFC    = 'NFC';
    case QR     = 'QR';
    case LEGACY = 'LEGACY';
}
