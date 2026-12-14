<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'uuid')) {
            Schema::table('users', function (Blueprint $table) {
                $table->uuid('uuid')->after('id')->nullable();
            });
        }

        if (! Schema::hasColumn('items', 'uuid')) {
            Schema::table('items', function (Blueprint $table) {
                $table->uuid('uuid')->after('id')->nullable();
            });
        }

        if (! Schema::hasColumn('items', 'user_uuid')) {
            Schema::table('items', function (Blueprint $table) {
                $table->uuid('user_uuid')->after('user_id')->nullable();
            });
        }

        DB::table('users')->whereNull('uuid')->orderBy('id')->each(function ($user) {
            DB::table('users')->where('id', $user->id)->update(['uuid' => Str::uuid()]);
        });

        DB::table('items')->whereNull('uuid')->orderBy('id')->each(function ($item) {
            $uuid = Str::uuid();
            $userUuid = null;
            if ($item->user_id) {
                $userUuid = DB::table('users')->where('id', $item->user_id)->value('uuid');
            }
            DB::table('items')->where('id', $item->id)->update([
                'uuid' => $uuid,
                'user_uuid' => $userUuid,
            ]);
        });

        try {
            Schema::table('users', function (Blueprint $table) {
                $table->uuid('uuid')->nullable(false)->unique()->change();
            });
        } catch (Exception $e) {
            // Unique constraint já existe
        }

        try {
            Schema::table('items', function (Blueprint $table) {
                $table->uuid('uuid')->nullable(false)->unique()->change();
            });
        } catch (Exception $e) {
            // Unique constraint já existe
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['uuid', 'user_uuid']);
        });
    }
};
