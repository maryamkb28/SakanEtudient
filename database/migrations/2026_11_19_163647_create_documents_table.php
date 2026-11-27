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
       Schema::create('documents', function (Blueprint $table) {
           $table->id();
           $table->foreignId('candidature_id')->constrained('candidatures')->onDelete('cascade');
           $table->string('type'); // CIN, diplome, releve_notes
           $table->string('chemin');
           $table->timestamps();
       });
   }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
