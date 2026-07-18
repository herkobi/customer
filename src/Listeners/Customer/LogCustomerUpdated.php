<?php

declare(strict_types=1);

namespace Herkobi\Customer\Listeners\Customer;

use App\Concerns\LogsActivity;
use Herkobi\Customer\Events\Customer\CustomerUpdatedEvent;

class LogCustomerUpdated
{
    use LogsActivity;

    public function handle(CustomerUpdatedEvent $event): void
    {
        $this->logActivity(
            logName: 'panel.service.customer',
            subject: $event->customer,
            causer: $event->causer,
            event: 'updated',
            message: "{$event->causer->name}, {$event->customer->name} müşterisini güncelledi.",
        );
    }
}
