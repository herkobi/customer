<?php

declare(strict_types=1);

namespace Herkobi\Customer\Http\Resources\Panel;

use Herkobi\Customer\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Customer
 */
class CustomerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'type_label' => $this->type->label(),
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'notes' => $this->notes,
            'status' => $this->status,
            'has_app_access' => $this->hasAppAccess(),
            'created_at' => $this->created_at,
        ];
    }
}
