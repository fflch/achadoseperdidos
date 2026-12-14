<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Item;
use App\Observers\ItemObserver;
use App\Policies\ItemPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFour();

        if (app()->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::policy(Item::class, ItemPolicy::class);

        Item::observe(ItemObserver::class);

        if (app()->isProduction()) {
            $conexao = config('database.default');

            $segredosObrigatorios = [
                'APP_KEY' => config('app.key'),
                'SENHAUNICA_KEY' => config('services.senhaunica.client_id'),
                'SENHAUNICA_SECRET' => config('services.senhaunica.client_secret'),
                'SENHAUNICA_CALLBACK_ID' => config('senhaunica.callback_id'),
            ];

            if (config("database.connections.{$conexao}.driver") !== 'sqlite') {
                $segredosObrigatorios['DB_PASSWORD'] = config("database.connections.{$conexao}.password");
            }

            foreach ($segredosObrigatorios as $nome => $valor) {
                if (empty($valor)) {
                    throw new \RuntimeException(
                        "ERRO CRÍTICO: Variável de segurança '{$nome}' não configurada."
                    );
                }
            }

            if (empty(config('senhaunica.admins'))) {
                throw new \RuntimeException(
                    'ERRO CRÍTICO: SENHAUNICA_ADMINS não configurado.'
                );
            }
        }
    }
}
