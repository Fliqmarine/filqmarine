<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class ModeArrival extends Enum
{
    const Air = "Air";
    const Sea = "Sea";
    const Courier = "Courier";
    const Truck = "Truck";
    const OnboardDelivery = "Onboard Delivery";
    const InternalRelease = "Release";
    const ExternalRelease = "External Release";
    const Scrap = "Scrap";
    const HandCarry = "Hand Carry";

}
