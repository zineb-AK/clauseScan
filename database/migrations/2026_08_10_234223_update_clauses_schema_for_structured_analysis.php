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
        if (Schema::hasColumn('clauses', 'type')) {
            Schema::table('clauses', function (Blueprint $table) {
                $table->renameColumn('type', 'type_clause');
                $table->renameColumn('content', 'contenu_original');
                $table->renameColumn('risk_level', 'niveau_risque');
                $table->renameColumn('explanation', 'explication');
                $table->text('recommandation');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('clauses', 'type_clause')) {
            Schema::table('clauses', function (Blueprint $table) {
                $table->renameColumn('type_clause', 'type');
                $table->renameColumn('contenu_original', 'content');
                $table->renameColumn('niveau_risque', 'risk_level');
                $table->renameColumn('explication', 'explanation');
                $table->dropColumn('recommandation');
            });
        }
    }
};
