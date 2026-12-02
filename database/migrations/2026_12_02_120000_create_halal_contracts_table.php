<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('halal_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_name');
            $table->date('signed_on')->nullable();
            $table->decimal('profit', 12, 2)->default(0);
            $table->boolean('riba_refused')->default(false);
            $table->string('contract_type');
            $table->string('scholar');
            $table->text('terms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('halal_contracts');
    }
};
