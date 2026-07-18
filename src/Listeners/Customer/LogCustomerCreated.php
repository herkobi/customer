<?php

declare(strict_types=1);

namespace Herkobi\Customer\Listeners\Customer;

use App\Concerns\LogsActivity;
use Herkobi\Customer\Events\Customer\CustomerCreatedEvent;

class LogCustomerCreated
{
    use LogsActivity;

    public function handle(CustomerCreatedEvent $event): void
    {
        $this->logActivity(
            logName: 'panel.service.customer',
            subject: $event->customer,
            causer: $event->causer,
            event: 'created',
            message: "{$event->causer->name}, {$event->customer->name} müşterisini oluşturdu.",
        );
    }
}
