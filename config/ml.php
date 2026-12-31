<?php

return [
    'api_url' => env('ML_API_URL', 'http://127.0.0.1:8001'),
    'predict_endpoint' => env('ML_PREDICT_ENDPOINT', '/predict'),
    'timeout_seconds' => (int) env('ML_API_TIMEOUT', 10),
];
