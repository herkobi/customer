<?php

declare(strict_types=1);

use App\Enums\Status;
use Herkobi\Customer\Enums\CustomerType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('type')->default(CustomerType::Individual->value)->index();
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            // App erişimi (müşteri hesabı) açılan müşterinin Account bağı;
            // bireysel/walk-in müşteride null kalır.
            $table->foreignUuid('account_id')->nullable()->unique()->constrained('accounts')->nullOnDelete();
            $table->string('status')->default(Status::Active->value)->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
