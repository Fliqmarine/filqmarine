<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class StageStatus extends Enum
{
    const Stage1  =  "Stage 1";
    const Stage2  =  "Stage 2";
    const Stage3  =  "Stage 3";
    const Stage4  =  "Stage 4";
}
