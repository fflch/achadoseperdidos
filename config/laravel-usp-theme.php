<?php

$menu = [
    [
        'text' => '<i class="fas fa-chart-pie"></i> Dashboard',
        'url' => 'dashboard',
    ],
    [
        'text' => '<i class="fas fa-box-open"></i> Itens',
        'url' => 'items',
    ],
    [
        'text' => '<i class="fas fa-chart-bar"></i> Estatísticas',
        'url' => 'statistics',
    ],
];

$right_menu = [
    [
        'text' => '<i class="fas fa-file-excel"></i> Excel',
        'url' => 'items/export',
        'align' => 'right',
    ],
];

// senhaunica-socialite adiciona itens admin (Usuários, Assumir identidade)
array_unshift($right_menu, ['key' => 'senhaunica-socialite']);

return [
    'title' => config('app.name'),
    'skin' => env('USP_THEME_SKIN', 'fflch'),
    'session_key' => 'laravel-usp-theme',
    'app_url' => config('app.url'),
    'logout_method' => 'POST',
    'logout_url' => '/logout',
    'login_url' => '/login',
    'menu' => $menu,
    'right_menu' => $right_menu,
    'mensagensFlash' => true,
    'cadastros_auxiliares_mensagens_integracao' => env('CADASTROS_AUXILIARES_MENSAGENS_INTEGRACAO', false),
    'cadastros_auxiliares_mensagens_endpoint_url' => env('CADASTROS_AUXILIARES_MENSAGENS_ENDPOINT_URL', ''),
    'cadastros_auxiliares_mensagens_sistema' => env('CADASTROS_AUXILIARES_SISTEMA_NAME', ''),
    'cadastros_auxiliares_mensagens_limite' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_LIMITE', 5),
    'cadastros_auxiliares_mensagens_timeout' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_TIMEOUT', 5),
    'cadastros_auxiliares_mensagens_refresh' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_REFRESH', 30),
    'cadastros_auxiliares_password' => env('CADASTROS_AUXILIARES_PASSWORD', ''),
    'container' => 'container-fluid',
];
