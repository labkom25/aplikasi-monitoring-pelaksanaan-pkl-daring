<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->enum('status', ['IN_REVIEW', 'APPROVED', 'REJECTED'])->default('IN_REVIEW')->after('photo');
            // Tambahkan kolom alasan penolakan, bisa null jika tidak ditolak
            $table->text('reject_reason')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropColumn(['status', 'reject_reason']);
        });
    }
};
