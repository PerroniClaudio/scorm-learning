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
        Schema::create('scorm_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('version')->default('1.2'); // Versione SCORM (1.2, 2004, etc)
            $table->string('identifier')->unique(); // Identificatore unico del pacchetto
            $table->string('entry_point')->nullable(); // File di avvio (index.html, etc)
            $table->string('file_path'); // Percorso del file zip caricato
            $table->string('extracted_path')->nullable(); // Percorso dei file estratti
            $table->json('manifest_data')->nullable(); // Dati del manifest SCORM
            $table->json('sco_data')->nullable(); // Dati degli SCO (Shareable Content Objects)
            $table->enum('status', ['pending', 'processing', 'ready', 'error'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['course_id', 'status']);
            $table->index('identifier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scorm_packages');
    }
};
