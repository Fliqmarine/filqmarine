<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PaymentStatus extends Enum
{
    const Draft = 'Draft';
    const InvoiceGenerated = 'Invoice Generated';
    const InvoiceOverdue = 'Invoice Overdue';
    const Overdue = 'Overdue';
    const PartiallyPaid = 'Partially Paid';
    const Paid = 'Paid';
    const PartiallyReceived = 'Partially Received';
    const Received = 'Received';
}
