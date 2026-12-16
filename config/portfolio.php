<?php

return [
    'admin_token' => env('PORTFOLIO_ADMIN_TOKEN'),
    'mutations_enabled' => filter_var(env('PORTFOLIO_MUTATIONS_ENABLED', false), FILTER_VALIDATE_BOOL),
];
