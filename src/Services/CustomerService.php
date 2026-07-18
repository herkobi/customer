<?php

declare(strict_types=1);

namespace Herkobi\Customer\Services;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Events\Panel\Members\MemberCreatedEvent;
use App\Exceptions\DefinitionGuardException;
use App\Models\Account;
use App\Models\User;
use Herkobi\Customer\Events\Customer\CustomerAppAccessGrantedEvent;
use Herkobi\Customer\Events\Customer\CustomerCreatedEvent;
use Herkobi\Customer\Events\Customer\CustomerDeletedEvent;
use Herkobi\Customer\Events\Customer\CustomerUpdatedEvent;
use Herkobi\Customer\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerService
{
    /**
     * @param  array{q?: string}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $search = $filters['q'] ?? '';

        return Customer::query()
            ->when($search !== '', fn ($query) => $query->search($search))
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * @param  array{name: string, type: string, phone?: ?string, email?: ?string, address?: ?string, notes?: ?string}  $data
     */
    public function create(array $data, User $causer): Customer
    {
        return DB::transaction(function () use ($data, $causer): Customer {
            $customer = Customer::create($data);

            CustomerCreatedEvent::dispatch($customer, $causer);

            return $customer;
        });
    }

    public function update(Customer $customer, array $data, User $causer): Customer
    {
        return DB::transaction(function () use ($customer, $data, $causer): Customer {
            $customer->update($data);

            CustomerUpdatedEvent::dispatch($customer, $causer);

            return $customer;
        });
    }

    public function delete(Customer $customer, User $causer): void
    {
        DB::transaction(function () use ($customer, $causer): void {
            $customer->delete();

            CustomerDeletedEvent::dispatch($customer, $causer);
        });
    }

    /**
     * Müşteri hesabı (app erişimi) açar: Account + member User oluşturur ve
     * müşteriyi hesaba bağlar. Davet e-postası CustomerAppAccessGrantedEvent
     * zinciriyle gönderilir.
     */
    public function grantAppAccess(Customer $customer, User $causer): User
    {
        if ($customer->hasAppAccess()) {
            throw new DefinitionGuardException('Bu müşterinin app erişimi zaten açık.');
        }

        if ($customer->email === null || $customer->email === '') {
            throw new DefinitionGuardException('App erişimi için müşterinin e-posta adresi gerekli.');
        }

        if (User::query()->where('email', $customer->email)->exists()) {
            throw new DefinitionGuardException('Bu e-posta adresiyle kayıtlı bir kullanıcı zaten var.');
        }

        return DB::transaction(function () use ($customer, $causer): User {
            $account = Account::query()->create([
                'code' => $this->uniqueAccountCode(),
                'title' => $customer->name,
            ]);

            $user = User::query()->create([
                'name' => $customer->name,
                'email' => $customer->email,
                'password' => Hash::make(Str::random(64)),
                'status' => UserStatus::Active,
                'user_type' => UserType::Member,
                'locale' => $causer->locale ?? config('app.locale'),
                'timezone' => $causer->timezone ?? config('app.timezone'),
                'account_id' => $account->getKey(),
            ]);

            $customer->update(['account_id' => $account->getKey()]);

            // Erişim açıldığında olayı yayınla. İlgili başka modüller (varsa)
            // bu olayı dinleyerek kendi kayıtlarını hesaba bağlayabilir; customer
            // onlara bağımlı değildir (olay = genel uzantı noktası).
            CustomerAppAccessGrantedEvent::dispatch($customer, $user, $causer);

            // Üye oluşturma zinciri: karşılama (şifre belirleme) e-postası ve
            // üye etkinlik kaydı mevcut listener'lar üzerinden işler.
            MemberCreatedEvent::dispatch($user, $causer, false);

            return $user;
        });
    }

    private function uniqueAccountCode(): string
    {
        do {
            $code = Str::lower(Str::random(10));
        } while (Account::query()->where('code', $code)->exists());

        return $code;
    }
}
