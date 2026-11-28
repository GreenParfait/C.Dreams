<?php

namespace App\Enums;

enum VoucherType: string
{
    case PERCENT = 'percent';
    case FIXED = 'fixed';
}