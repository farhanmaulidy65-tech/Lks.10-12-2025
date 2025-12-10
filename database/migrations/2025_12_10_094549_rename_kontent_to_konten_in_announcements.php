<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->renameColumn('kontent_pengumuman', 'konten_pengumuman');
    });
}

    public function down()
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->renameColumn('konten_pengumuman', 'kontent_pengumuman');
    });
}

};
