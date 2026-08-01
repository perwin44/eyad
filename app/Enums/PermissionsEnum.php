<?php

namespace App\Enums;

enum PermissionsEnum : String
{
    case ApproveVendors = 'ApproveVendors';
    case SellProducts = 'SellProducts';
    case BuyProducts = 'BuyProducts';
}