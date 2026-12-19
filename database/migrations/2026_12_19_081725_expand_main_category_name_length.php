<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement(
            "ALTER TABLE main_categories MODIFY main_category VARCHAR(100) NOT NULL COMMENT 'メインカテゴリー名'"
        );
    }

    public function down()
    {
        if (DB::table('main_categories')
            ->whereRaw('CHAR_LENGTH(main_category) > 60')
            ->exists()) {
            throw new \RuntimeException('60文字を超えるデータがあります。');
        }

        DB::statement(
            "ALTER TABLE main_categories MODIFY main_category VARCHAR(60) NOT NULL COMMENT 'メインカテゴリー名'"
        );
    }
};
