<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class ManifestStatus extends Enum
{
    const ManifestCreated = "Manifest Created";
    const ManifestSent = "Manifest Sent";
    const PreAlertCreated = "PreAlert Created";
    const PreAlertStage2 = "PreAlert Stage 2";
    const PreAlertStage3 = "PreAlert Stage 3";
    const PreAlertStage4 = "PreAlert Stage 4";
    const Completed = "Completed";
}
