<?php

namespace App\Controllers;

require_once __DIR__ . '/../vendor/autoload.php';

use RedBeanPHP\R as R;

class UserController extends BaseController
{
    public function login()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        renderTemplate('users/login.twig', [
            'controllerName' => 'Login',
            'title' => 'Login',
            'username' => $username,
        ]);
    }

    public function loginPost()
    {
        $user = R::find('users', 'username = ?', [$_POST['username']]);
        if (
            empty($_POST['username']) ||
            empty($_POST['password'])
        ) {
            renderTemplate('users/login.twig', [
                'controllerName' => 'Login',
                'title' => 'Login',
                'error' => 'Please fill in all fields',
            ]);
            return;
        }

        $userBean = $user ? reset($user) : null;

        if (!$userBean || !password_verify($_POST['password'], $userBean->password)) {
            renderTemplate('users/login.twig', [
                'controllerName' => 'Login',
                'title' => 'login',
                'error' => 'Invalid username or password',
            ]);
            return;
        } else {
            $_SESSION['user'] = $userBean->id;
            header('Location: /recipe');
            exit;
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: /user/login');
        exit;
    }

    public function register()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        renderTemplate('users/register.twig', [
            'controllerName' => 'Register',
            'title' => 'Register',
            'username' => $username,

        ]);
    }

    public function registerPost()
    {
        $existingUser = R::findOne('users', 'username = ?', [$_POST['username']]);

        if (
            empty($_POST['username']) ||
            empty($_POST['password']) ||
            empty($_POST['confirm_password'])
        ) {
            renderTemplate('users/register.twig', [
                'controllerName' => 'Register',
                'title' => 'Register',
                'error' => 'All fields are required',
            ]);
            return;
        } elseif ($_POST['password'] !== $_POST['confirm_password']) {
            renderTemplate('users/register.twig', [
                'controllerName' => 'Register',
                'title' => 'Register',
                'error' => 'Passwords did not match',
            ]);
            return;
        } elseif ($existingUser) {
            renderTemplate('users/register.twig', [
                'controllerName' => 'Register',
                'title' => 'Register',
                'error' => 'Username is already in use',
            ]);
        } elseif (
            !empty($_POST['username']) &&
            !empty($_POST['password']) &&
            $_POST['password'] === $_POST['confirm_password'] &&
            !$existingUser
        ) {
            $user = R::dispense('users');
            $user->username = $_POST['username'];
            $user->password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            R::store($user);
            $_SESSION['user'] = $user->id;
            header('Location: /recipe');
            exit;
        }
    }
}
