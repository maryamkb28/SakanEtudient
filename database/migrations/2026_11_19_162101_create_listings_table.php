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
       Schema::create('listings', function (Blueprint $table) {
           $table->id();

           $table->foreignId('user_id')
                 ->constrained()
                 ->cascadeOnDelete();

           $table->foreignId('establishment_id')
                 ->nullable()
                 ->constrained()
                 ->nullOnDelete();

           $table->string('title');
           $table->text('description');
           $table->string('type');
           $table->decimal('price', 10, 2);
           $table->string('city');
           $table->string('neighborhood');
           $table->string('address')->nullable();
           $table->integer('surface')->nullable();
           $table->integer('rooms')->nullable();
           $table->boolean('is_available')->default(true);
           $table->string('status')->default('pending');

           $table->timestamps();
       });
   }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
