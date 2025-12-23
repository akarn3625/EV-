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
        Schema::create('partnership_requests', function (Blueprint $table) {
        $table->id();

        $table->string('full_name');
        $table->string('role');
        $table->string('organization');
        $table->string('email');
        $table->string('phone');

        $table->json('links')->nullable();

        $table->text('objective');

        $table->string('collaboration_type');
        $table->string('other_collaboration')->nullable();

        $table->string('event_program')->nullable();

        $table->string('proposal_file')->nullable();

        $table->boolean('agreement')->default(false);

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partnership_requests');
    }
};
