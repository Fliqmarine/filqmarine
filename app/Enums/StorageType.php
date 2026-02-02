<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class StorageType extends Enum
{
    const Bonded =   'Bonded';
    const Non_Bonded =   'Non-Bonded';
}
