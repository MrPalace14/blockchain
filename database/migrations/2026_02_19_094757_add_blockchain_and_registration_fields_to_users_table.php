<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Matriculation number
            $table->string('matriculation_number')->nullable()->unique()->after('id');
            
            // Phone
            $table->string('phone')->nullable()->after('email');
            
            // Blockchain fields (NULL until admin approves)
            $table->string('did')->nullable()->unique()->after('phone');
            $table->string('public_key')->nullable()->after('did');
            $table->string('wallet_id')->nullable()->after('public_key');
            
            // Academic fields
            $table->foreignId('faculty_id')->nullable()->constrained()->onDelete('set null')->after('wallet_id');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null')->after('faculty_id');
            $table->foreignId('option_id')->nullable()->constrained()->onDelete('set null')->after('department_id');
            
            // Approval status
            $table->enum('status', ['pending_approval', 'approved', 'rejected'])->default('pending_approval')->after('option_id');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->after('status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'matriculation_number',
                'phone',
                'did',
                'public_key',
                'wallet_id',
                'faculty_id',
                'department_id',
                'option_id',
                'status',
                'approved_by',
                'approved_at'
            ]);
        });
    }
};