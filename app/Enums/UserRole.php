<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class UserRole extends Enum
{
    const SuperAdmin = "Super Admin";
    const Admin = "Admin";
    const OppManager = "Operations Manager";
    const Agent = "Agent";
    const Client = "Client";
    const Hub = "Hub";
}
