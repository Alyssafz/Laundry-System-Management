<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Nullable karena diisi belakangan oleh admin
        Schema::table('users', fn (Blueprint $t) => $t->string('no_telp', 15)->nullable());
    }
    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('no_telp'));
    }
};
