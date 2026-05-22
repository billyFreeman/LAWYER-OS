<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('cases', function (Blueprint $table) {
        $table->id();

        $table->foreignId('tenant_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('client_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('title');
        $table->text('description')->nullable();

        $table->enum('status', ['open', 'pending', 'closed'])
            ->default('open')
            ->index();

        $table->timestamp('started_at')->nullable();
        $table->timestamp('closed_at')->nullable();

        $table->timestamps();
        $table->softDeletes();


    });
}
};
