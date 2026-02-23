<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registration_invitations', function (Blueprint $table) {
            $table->id();
                                    $table->string('matriculation_number')->unique();
            $table->string('email');
            $table->string('registration_token')->unique();
            $table->timestamp('token_expires_at');
            $table->boolean('token_used')->default(false);
            // $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_invitations');
    }
};
