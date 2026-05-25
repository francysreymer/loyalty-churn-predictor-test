<?php

return [
    'url' => env('SYNAPCORES_URL', 'http://127.0.0.1:8080'),
    'api_key' => env('SYNAPCORES_API_KEY'),
    'timeout' => (int) env('SYNAPCORES_TIMEOUT', 180),
    'experiment_name' => env('SYNAPCORES_EXPERIMENT', 'churn_v1'),
];
