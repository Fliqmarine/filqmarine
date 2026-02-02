<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PackageType extends Enum
{
    const Carton = "Carton";
    const WoodenPallet = "Wooden Pallet";
    const PlasticPallet = "Plastic Pallet";
    const Crate = "Crate";
    const WoodenCasing = "Wooden Casing";
    const Documents = "Documents";
    const BundlePipes = "Bundle/Pipes";
}
