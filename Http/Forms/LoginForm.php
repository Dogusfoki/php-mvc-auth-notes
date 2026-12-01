<?php

namespace Http\Forms;

class LoginForm
{
    protected $errors = [];

    public function validate($email, $password)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $this->errors['password'] = 'Password must be at least 8 characters.';
        }
        return empty($this->errors);

    }

    public function error($field, $message)
    {
        $this->errors[$field] = $message;
    }

    public function errors()
    {
        return $this->errors;
    }

}
