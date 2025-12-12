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
        Schema::create('pannes', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255);
            $table->date('date_signalement');
            $table->integer('etat')->default(0);
            $table->foreignId('bien_id')->constrained('create_biens')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('type_biens')->onDelete('cascade');
            $table->foreignId('affectation_id')->nullable()->constrained('affectations')->onDelete('cascade');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pannes');
    }
};
