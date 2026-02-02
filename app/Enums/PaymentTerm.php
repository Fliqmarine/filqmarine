<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PaymentTerm extends Enum
{
    const COD = "COD";

    const _10 = "10 Days";
    const _15 = "15 Days";
    const _30 = "30 Days";
    const _60 = "60 Days";
}
