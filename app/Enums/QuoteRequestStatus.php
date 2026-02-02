<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()`
 */
final class QuoteRequestStatus extends Enum
{
    const HubPending =   1; // Hub has not yet responded to the quote request
    const HubTariff =    2;  // Hub has responded to the quote request with a tariff
    const HubTariffApproved =  3;  // Hub Tariff has been approved by the admin
    const HubTariffRejected =  4;  // Hub Tariff has been rejected by the admin
    const ClientPending = 5; // Client has not yet responded to the quote request
    const ClientTariff =  6;  // Client has responded to the quote request with a tariff
    const ClientTariffApproved =  7;  // Client Tariff has been approved by the admin
    const ClientTariffRejected =  8;  // Client Tariff has been rejected by the admin
    const ClientCancelled = 9; // Client has cancelled the quote request
    const ManifestCreated = 10; // Manifest has been created
    const QuoteCancelled = 11; // Manifest has been created
    const ManifestDeleted = 12; // Manifest has been created
}
