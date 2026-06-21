<?php

view('sessions/create', [
    'heading' => 'Login',
    'errors'  => \Core\Session::get('errors', []),
]);
