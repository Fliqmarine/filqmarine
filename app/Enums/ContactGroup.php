<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class ContactGroup extends Enum
{
    const Client = "1";
    const Hub = "2";
    const FliqAgent = "3";
    const SubAgent = "4";
    const SubAgentOnBoard = "5";
    const SubAgentOnExport = "6";
    const OwnersAgent = "7";
    const Supplier = "8";
    const FliqAgentOnBoard = "9";
    const FliqAgentOnExport = "10";
}
