<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // Migration terpisah agar data lama tidak perlu dihapus
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('foto')->nullable());
    }
    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('foto'));
    }
};
