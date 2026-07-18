<?php

declare(strict_types=1);

namespace Herkobi\Customer\Events\Customer;

use App\Models\User;
use Herkobi\Customer\Models\Customer;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CustomerAppAccessGrantedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Customer $customer,
        public readonly User $user,
        public readonly User $causer,
    ) {}
}
