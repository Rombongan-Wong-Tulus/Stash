<?php

namespace App\Enums;

enum ChangeAction: string
{
    case Update = 'UPDATE';
    case StatusChange = 'STATUS_CHANGE';
    case Delete = 'DELETE';
}
