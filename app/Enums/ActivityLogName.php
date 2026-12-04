<?php

namespace App\Enums;

enum ActivityLogName: string
{
    case Catalog = 'catalog';
    case PurchasePlans = 'purchase_plans';
    case Users = 'users';
}
