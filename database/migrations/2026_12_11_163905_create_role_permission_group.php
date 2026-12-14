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
        Schema::create('role_permission_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId("role_group_id")->constrained("role_groups")->onDelete("cascade");
            $table->foreignId("role_permission_id")->constrained("role_permissions")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permission_group');
    }
};
