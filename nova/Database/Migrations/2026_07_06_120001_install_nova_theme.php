<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Nova uses the core CMS schema. This migration is a placeholder showing
        // how theme-specific migrations can live inside the theme folder.
        if (! DB::table('setting')->where('language', 'fa')->exists()) {
            return;
        }
    }

    public function down(): void
    {
        //
    }
};
