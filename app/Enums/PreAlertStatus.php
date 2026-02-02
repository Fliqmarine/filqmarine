<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PreAlertStatus extends Enum
{
    const Stage1 = "Stage1";
    const Stage2 = "Stage2";
    const InvoiceCreated = "invoice created";
}
