<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Antes era un booleano exclusivo de navidad (tema_navidad); con año
        // nuevo encima hubiera hecho falta otro booleano más, y con eso un
        // orden de prioridad a mano en el cliente. Un solo campo con el tema
        // activo deja al backend decidir cuál se muestra, sin ambigüedad.
        Schema::table('app_versions', function (Blueprint $table) {
            $table->string('tema_activo')->default('ninguno')->after('url_ios');
        });

        DB::table('app_versions')
            ->where('tema_navidad', true)
            ->update(['tema_activo' => 'navidad']);

        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropColumn('tema_navidad');
        });
    }

    public function down(): void
    {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->boolean('tema_navidad')->default(false)->after('url_ios');
        });

        DB::table('app_versions')
            ->where('tema_activo', 'navidad')
            ->update(['tema_navidad' => true]);

        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropColumn('tema_activo');
        });
    }
};
