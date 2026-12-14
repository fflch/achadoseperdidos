<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->text('receiver_doc')->nullable()->change();
        });

        DB::table('items')
            ->whereNotNull('receiver_doc')
            ->orderBy('id')
            ->each(function (object $item): void {
                try {
                    Crypt::decryptString($item->receiver_doc);
                } catch (Throwable) {
                    DB::table('items')
                        ->where('id', $item->id)
                        ->update(['receiver_doc' => Crypt::encryptString($item->receiver_doc)]);
                }
            });
    }

    public function down(): void
    {
        DB::table('items')
            ->whereNotNull('receiver_doc')
            ->orderBy('id')
            ->each(function (object $item): void {
                try {
                    $valor = Crypt::decryptString($item->receiver_doc);
                } catch (Throwable) {
                    $valor = $item->receiver_doc;
                }

                DB::table('items')
                    ->where('id', $item->id)
                    ->update(['receiver_doc' => $valor]);
            });

        Schema::table('items', function (Blueprint $table) {
            $table->string('receiver_doc')->nullable()->change();
        });
    }
};
