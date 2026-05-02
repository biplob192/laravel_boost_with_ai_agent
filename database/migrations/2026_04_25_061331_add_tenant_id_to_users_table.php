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
        Schema::table('users', function (Blueprint $table) {
            $table->string('tenant_id')->nullable();

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');

            // Drop the existing unique index on email
            $table->dropUnique('users_email_unique');

            // Create a composite unique index on email + tenant_id
            $table->unique(['email', 'tenant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_tenant_id_unique');
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');

            // Restore the original unique index on email
            $table->unique('email');
        });
    }
};
