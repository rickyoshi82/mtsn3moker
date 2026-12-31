<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sesi Login Berbasis Token
    |--------------------------------------------------------------------------
    |
    | Setiap sesi login memakai token UUID di awal URL, misalnya
    | "/9f8a.../login". Token tersebut menentukan nama cookie sesi sehingga
    | beberapa pengguna dapat login bersamaan di browser yang sama tanpa
    | saling mengganggu.
    |
    | Cookie sesi harus host-only (SESSION_DOMAIN=null) dan nilai token harus
    | tetap berada di URL selama sesi dipakai.
    |
    */

    'enabled' => filter_var(env('SESSION_TOKEN_ENABLED', true), FILTER_VALIDATE_BOOL),
];
