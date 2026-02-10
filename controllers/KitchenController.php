<?php

namespace App\Controllers;

require_once __DIR__ . '/../vendor/autoload.php';

use RedBeanPHP\R as R;

class KitchenController extends BaseController
{
    public function index()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        $kitchens = R::findAll('kitchens');
        renderTemplate('kitchens/index.twig', [
            'kitchens' => $kitchens,
            'controllerName' => 'Kitchens',
            'activeController' => 'kitchen',
            'title' => 'Kitchens',
            'username' => $username,
        ]);
    }

    public function show()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        $kitchen = $this->getBeanById('kitchens', 'id');
        if ($kitchen === 'no_id') {
            error(404, 'No kitchen ID specified');
            return;
        } elseif ($kitchen === 'invalid_id') {
            error(404, 'Kitchen not found');
            return;
        }

        $recipes = R::findAll('recipes', 'kitchens_id=?', [$kitchen->id]);
        renderTemplate('kitchens/show.twig', [
            'kitchen' => $kitchen,
            'controllerName' => 'Kitchens',
            'activeController' => 'kitchen',
            'title' => $kitchen->name,
            'recipes' => $recipes,
            'username' => $username,
        ]);
    }

    public function create()
    {
        $this->authorizeUser();

        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        renderTemplate('kitchens/create.twig', [
            'controllerName' => 'New Kitchen',
            'activeController' => 'kitchen',
            'title' => 'New kitchen',
            'username' => $username,
        ]);
    }

    public function createPost()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        if (
            empty($_POST['name']) ||
            empty($_POST['description'])
        ) {
            renderTemplate('kitchens/create.twig', [
                'controllerName' => 'New Kitchen',
                'activeController' => 'kitchen',
                'title' => 'New kitchen',
                'required' => 'Please fill in all fields',
                'username' => $username,
            ]);
            return;
        }

        $kitchen = R::dispense('kitchens');
        $kitchen->name = $_POST['name'];
        $kitchen->description = $_POST['description'];
        R::store($kitchen);

        header('Location: /kitchen/show?id=' . $kitchen->id);
        exit;
    }

    public function edit()
    {
        $this->authorizeUser();

        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        $kitchen = $this->getBeanById('kitchens', 'id');
        if ($kitchen === 'no_id') {
            error(404, 'No kitchen ID specified');
            return;
        } elseif ($kitchen === 'invalid_id') {
            error(404, 'Kitchen not found');
            return;
        }

        renderTemplate('kitchens/edit.twig', [
            'controllerName' => 'Edit Kitchen',
            'activeController' => 'kitchen',
            'title' => 'Edit Kitchen',
            'kitchen' => $kitchen,
            'username' => $username,
        ]);
    }

    public function editPost()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        $kitchen = $this->getBeanById('kitchens', 'id');
        if ($kitchen === 'no_id' || $kitchen === 'invalid_id') {
            error(404, 'Kitchen not found');
            return;
        }

        if (
            empty($_POST['name']) ||
            empty($_POST['description'])
        ) {
            renderTemplate('kitchens/edit.twig', [
                'controllerName' => 'Edit Kitchen',
                'activeController' => 'kitchen',
                'title' => 'Edit Kitchen',
                'required' => 'Please fill in all fields',
                'kitchen' => $kitchen,
                'username' => $username,
            ]);
            return;
        }

        $kitchen->name = $_POST['name'];
        $kitchen->description = $_POST['description'];
        R::store($kitchen);

        header('Location: /kitchen/show?id=' . $kitchen->id);
        exit;
    }
}
