<?php

declare(strict_types=1);

namespace Herkobi\Customer\Listeners\Customer;

use App\Concerns\LogsActivity;
use Herkobi\Customer\Events\Customer\CustomerDeletedEvent;

class LogCustomerDeleted
{
    use LogsActivity;

    public function handle(CustomerDeletedEvent $event): void
    {
        $this->logActivity(
            logName: 'panel.service.customer',
            subject: $event->customer,
            causer: $event->causer,
            event: 'deleted',
            message: "{$event->causer->name}, {$event->customer->name} müşterisini sildi.",
        );
    }
}
