<?php

namespace App\Modules\Orders\Enums;

enum OrderStatus: string
{
    case PENDING = 'PENDING';
    case CONFIRMED = 'CONFIRMED';
    case PROCESSING = 'PROCESSING';
    case PACKED = 'PACKED';
    case SHIPPED = 'SHIPPED';
    case OUT_FOR_DELIVERY = 'OUT_FOR_DELIVERY';
    case DELIVERED = 'DELIVERED';
    case CANCELLED = 'CANCELLED';
    case RETURN_REQUESTED = 'RETURN_REQUESTED';
    case RETURN_ACCEPTED = 'RETURN_ACCEPTED';
    case RETURN_REJECTED = 'RETURN_REJECTED';
    case RETURNED = 'RETURNED';
}
