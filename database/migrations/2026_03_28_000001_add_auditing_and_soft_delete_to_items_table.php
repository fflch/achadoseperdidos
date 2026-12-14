<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Soft delete
            $table->softDeletes();

            // Índices para buscas frequentes
            $table->index('status');
            $table->index('name');
            $table->index(['status', 'found_at']);

            // Auditoria
            $table->foreignId('criado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('atualizado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
            $table->dropIndex(['name']);
            $table->dropIndex(['status', 'found_at']);
            $table->dropForeign(['criado_por']);
            $table->dropForeign(['atualizado_por']);
            $table->dropColumn(['criado_por', 'atualizado_por']);
        });
    }
};
