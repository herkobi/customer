<?php

declare(strict_types=1);

namespace Herkobi\Customer\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\HasStatus;
use App\Enums\Status;
use Herkobi\Customer\Database\Factories\CustomerFactory;
use Herkobi\Customer\Enums\CustomerType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'type',
    'phone',
    'email',
    'address',
    'notes',
    'account_id',
    'status',
])]
class Customer extends Model
{
    use BelongsToAccount, HasFactory, HasStatus, HasUuids, SoftDeletes;

    // Paket içinde factory adı otomatik tahmin edilemez (App\ varsayımı);
    // modele açıkça bağlanır (karar.md §6).
    protected static string $factory = CustomerFactory::class;

    protected function casts(): array
    {
        return [
            'type' => CustomerType::class,
            'status' => Status::class,
        ];
    }

    /**
     * App erişimi (müşteri hesabı) açılmış müşteri.
     */
    public function hasAppAccess(): bool
    {
        return $this->account_id !== null;
    }

    /**
     * Ad / telefon / e-posta üzerinden arama.
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $escaped = addcslashes($term, '%_\\');

        $query->where(function (Builder $q) use ($escaped) {
            $q->where('name', 'like', '%'.$escaped.'%')
                ->orWhere('phone', 'like', '%'.$escaped.'%')
                ->orWhere('email', 'like', '%'.$escaped.'%');
        });
    }
}
