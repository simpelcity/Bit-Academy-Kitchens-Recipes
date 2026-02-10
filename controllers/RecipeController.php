<?php

namespace App\Controllers;

require_once __DIR__ . '/../vendor/autoload.php';

use RedBeanPHP\R as R;

class RecipeController extends BaseController
{
    public const LEVELS = ['easy', 'medium', 'hard'];
    public const TYPES = ['breakfast', 'lunch', 'dinner'];

    public function index()
    {
        $username = null;
        if (isset($_SESSION['user'])) {
            $user = R::load('users', $_SESSION['user']);
            if ($user && $user->id) {
                $username = $user->username;
            }
        }

        $recipes = R::findAll('recipes');
        renderTemplate('recipes/index.twig', [
            'recipes' => $recipes,
            'controllerName' => 'Recipes',
            'activeController' => 'recipe',
            'title' => 'Recipes',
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

        $recipe = $this->getBeanById('recipes', 'id');
        if ($recipe === 'no_id') {
            error(404, 'No recipe ID specified');
            return;
        } elseif ($recipe === 'invalid_id') {
            error(404, 'Recipe not found');
            return;
        }

        $kitchen = R::findOne('kitchens', 'id=?', [$recipe->kitchens_id]);
        renderTemplate('recipes/show.twig', [
            'recipe' => $recipe,
            'controllerName' => 'Recipes',
            'activeController' => 'recipe',
            'title' => $recipe->name,
            'kitchen' => $kitchen,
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

        $kitchens = R::findAll('kitchens');
        renderTemplate('recipes/create.twig', [
            'controllerName' => 'New Recipe',
            'activeController' => 'recipe',
            'title' => 'New recipe',
            'levels' => self::LEVELS,
            'types' => self::TYPES,
            'kitchens' => $kitchens,
            'username' => $username,
        ]);
    }

    public function createPost()
    {


        if (
            empty($_POST['name']) ||
            empty($_POST['type']) ||
            empty($_POST['level']) ||
            empty($_POST['kitchen'])
        ) {
            $kitchens = R::findAll('kitchens');
            renderTemplate('recipes/create.twig', [
                'controllerName' => 'New Recipe',
                'activeController' => 'recipe',
                'title' => 'New recipe',
                'required' => 'Please fill in all fields',
                'levels' => self::LEVELS,
                'types' => self::TYPES,
                'kitchens' => $kitchens,

            ]);
            return;
        }

        $recipe = R::dispense('recipes');
        $recipe->name = $_POST['name'];
        $recipe->type = $_POST['type'];
        $recipe->level = $_POST['level'];
        $recipe->kitchens_id = $_POST['kitchen'];
        R::store($recipe);

        header('Location: /recipe/show?id=' . $recipe->id);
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

        $recipe = $this->getBeanById('recipes', 'id');
        $kitchens = R::findAll('kitchens');
        if ($recipe === 'no_id') {
            error(404, 'No recipe ID specified');
            return;
        } elseif ($recipe === 'invalid_id') {
            error(404, 'Recipe not found');
            return;
        }

        renderTemplate('recipes/edit.twig', [
            'controllerName' => 'Edit Recipe',
            'activeController' => 'recipe',
            'title' => 'Edit recipe',
            'levels' => self::LEVELS,
            'types' => self::TYPES,
            'kitchens' => $kitchens,
            'recipe' => $recipe,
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

        $recipe = $this->getBeanById('recipes', 'id');
        $kitchens = R::findAll('kitchens');
        if ($recipe === 'no_id' || $recipe === 'invalid_id') {
            error(404, 'Recipe not found');
            return;
        }

        if (
            empty($_POST['name']) ||
            empty($_POST['type']) ||
            empty($_POST['level']) ||
            empty($_POST['kitchen'])
        ) {
            renderTemplate('recipes/edit.twig', [
                'controllerName' => 'Edit Recipe',
                'activeController' => 'recipe',
                'title' => 'edit recipe',
                'required' => 'Please fill in all fields',
                'levels' => self::LEVELS,
                'types' => self::TYPES,
                'kitchens' => $kitchens,
                'recipe' => $recipe,
                'username' => $username,
            ]);
            return;
        }

        $recipe->name = $_POST['name'];
        $recipe->type = $_POST['type'];
        $recipe->level = $_POST['level'];
        $recipe->kitchens_id = $_POST['kitchen'];
        R::store($recipe);

        header('Location: /kitchen/show?id=' . $recipe->kitchens_id);
        exit;
    }
}
