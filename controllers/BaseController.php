<?php

namespace App\Controllers;

require_once __DIR__ . '/../vendor/autoload.php';

use RedBeanPHP\R as R;

R::setup(
    'mysql:host=localhost;dbname=fullstack-framework;charset=utf8mb4',
    'bit_academy',
    'bit_academy'
);

class BaseController
{
    public function getBeanById($typeOfBean, $queryStringKey)
    {
        if (!isset($_GET[$queryStringKey]) || $_GET[$queryStringKey] === '') {
            return 'no_id';
        }
        $id = (int)$_GET[$queryStringKey];
        $bean = R::findOne($typeOfBean, 'id = ?', [$id]);
        if (!$bean) {
            return 'invalid_id';
        }
        return $bean;
    }

    public function authorizeUser()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user'] === '') {
            header('Location: /user/login');
            exit;
        } else {
            return $_SESSION['user'];
        }
    }
}
