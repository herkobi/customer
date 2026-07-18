<?php

declare(strict_types=1);

namespace Herkobi\Customer\Listeners\Customer;

use App\Concerns\LogsActivity;
use Herkobi\Customer\Events\Customer\CustomerAppAccessGrantedEvent;

class LogCustomerAppAccessGranted
{
    use LogsActivity;

    public function handle(CustomerAppAccessGrantedEvent $event): void
    {
        $this->logActivity(
            logName: 'panel.service.customer',
            subject: $event->customer,
            causer: $event->causer,
            event: 'app_access_granted',
            message: "{$event->causer->name}, {$event->customer->name} müşterisi için uygulama erişimi (müşteri hesabı) açtı.",
            properties: [
                'user_id' => $event->user->id,
                'account_id' => $event->customer->account_id,
            ],
        );
    }
}
