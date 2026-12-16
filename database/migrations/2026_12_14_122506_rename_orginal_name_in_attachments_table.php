<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up(): void
{
    Schema::table('attachments', function (Blueprint $table) {
        $table->renameColumn('orginal_name', 'original_name');
    });
}

public function down(): void
{
    Schema::table('attachments', function (Blueprint $table) {
        $table->renameColumn('original_name', 'orginal_name');
    });
}
};
