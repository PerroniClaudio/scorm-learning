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
        Schema::create('scorm_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('scorm_package_id')->constrained()->onDelete('cascade');
            $table->string('sco_identifier'); // Identificatore dell'SCO
            $table->string('element'); // Nome dell'elemento SCORM (es. cmi.core.lesson_status)
            $table->text('value')->nullable(); // Valore dell'elemento
            $table->timestamp('timestamp')->useCurrent(); // Timestamp dell'evento
            $table->string('session_id')->nullable(); // ID della sessione
            $table->timestamps();

            $table->index(['user_id', 'scorm_package_id']);
            $table->index(['sco_identifier', 'element']);
            $table->index('session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scorm_tracking');
    }
};
