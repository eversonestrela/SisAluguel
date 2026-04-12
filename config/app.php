<?php

return [
    'name'    => $_ENV['APP_NAME']  ?? 'SisAluguel',
    'env'     => $_ENV['APP_ENV']   ?? getenv('APP_ENV')  ?? 'production',
    'debug'   => filter_var($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG') ?? false, FILTER_VALIDATE_BOOLEAN),
    'key'     => $_ENV['APP_KEY']   ?? getenv('APP_KEY')  ?? 'change-me-in-production',
    'timezone'=> 'America/Sao_Paulo',
    'locale'  => 'pt_BR',
    'upload_path' => PUBLIC_PATH . '/uploads',
    'per_page'    => 15,
];
