<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Administrator Account
    |--------------------------------------------------------------------------
    |
    | Credentials for the single administrator account. The plain-text
    | password lives only in the local .env file and is hashed by the
    | AdminSeeder before it is stored in the database.
    |
    */

    'name' => env('ADMIN_NAME', 'Administrator'),

    'username' => env('ADMIN_USERNAME'),

    'password' => env('ADMIN_PASSWORD'),

    'email' => env('ADMIN_EMAIL'),
];
