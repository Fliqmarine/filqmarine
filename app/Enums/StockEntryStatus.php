<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class StockEntryStatus extends Enum
{
    const ONSTOCK  =  "Stock";
    const NEW  =  "New";
    const HOLD  =  "Hold";
    const LANDEDGOODS = "Landed Goods";
    const SHIPPED = "Shipped";
    const TRANSIT = "Transit";
    const PENDING  = "Pending";
    const STORAGE  = "Storage";
    const InProcess  = "In Process";
    const QuoteRequested  = "Quote Requested";
    const Finished  = "Delivered";
    const Received  = "Received";
}
