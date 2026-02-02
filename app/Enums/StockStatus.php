<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class StockStatus extends Enum
{
    const NEW  =  "New";

    const StockCreated  =  "Stock Created";
    const QuoteRequestCreated  =  "Quote Request Created";
    const ManifestCreated  =  "Manifest Created";
    const PreAlertCreated = "Pre Alert Created";
    const Transit = "Transit";
    const CustomClearance = "Clearance In Progress";
    const Received = "Received";
    const Cancelled = "Cancelled";
    const Completed = "Shipped";
    const Finished = "Delivered";
}
