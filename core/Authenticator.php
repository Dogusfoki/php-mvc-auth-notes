<?php

namespace Core;

use Core\Session;

class Authenticator
{
    public function attempt($email, $password)
    {
        return false;
    }

    public function login($user)
    {
        $_SESSION['user'] = [
            'email' => $user['email'],
            'id' => $user['id']
        ];
        session_regenerate_id(true);
    }

    public function logout()
    {
        \Core\Session::destroy();
    }
}
