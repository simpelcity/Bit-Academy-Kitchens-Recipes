<?php

require_once __DIR__ . '/vendor/autoload.php';

use RedBeanPHP\R as R;

$host = 'localhost';
$dbname = 'fullstack-framework';
$username = 'bit_academy';
$password = 'bit_academy';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $conn = new PDO($dsn, $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    throw new PDOException("Connection failed: " . $error->getMessage(), (int)$error->getCode());
}

$recipes = [
    [
        'name'  => 'Pannekoeken',
        'type'  => 'dinner',
        'level' => 'easy',
        'kitchens_id' => 4,
    ],
    [
        'name'  => 'Tosti',
        'type'  => 'lunch',
        'level' => 'easy',
        'kitchens_id' => 1,
    ],
    [
        'name'  => 'Boeren ommelet',
        'type'  => 'lunch',
        'level' => 'easy',
        'kitchens_id' => 1,
    ],
    [
        'name'  => 'Broodje Pulled Pork',
        'type'  => 'lunch',
        'level' => 'hard',
        'kitchens_id' => 3,
    ],
    [
        'name'  => 'Hutspot met draadjesvlees',
        'type'  => 'dinner',
        'level' => 'medium',
        'kitchens_id' => 3,
    ],
    [
        'name'  => 'Nasi Goreng met Babi ketjap',
        'type'  => 'dinner',
        'level' => 'hard',
        'kitchens_id' => 2,
    ],
];

$kitchens = [
    [
        'name' => 'Franse keuken',
        'description' =>
        'De Franse keuken is een internationaal gewaardeerde keuken met een lange traditie. Deze keuken wordt gekenmerkt door een zeer grote diversiteit, 
        zoals dat ook wel gezien wordt in de Chinese keuken en Indische keuken.',
    ],
    [
        'name' => 'Chinese keuken',
        'description' =>
        'De Chinese keuken is de culinaire traditie van China en de Chinesen die in de diaspora leven, hoofdzakelijk in Zuid-Oost-Azië. 
        Door de grootte van China en de aanwezigheid van vele volkeren met eigen culturen, door klimatologische afhankelijkheden en regionale voedselbronnen zijn de variaties groot.',
    ],
    [
        'name' => 'Hollandse keuken',
        'description' =>
        'De Nederlandse keuken is met name geïnspireerd door het landbouwverleden van Nederland. Alhoewel de keuken per streek kan verschillen en er regionale specialiteiten bestaan, 
        zijn er voor Nederland typisch geachte gerechten. Nederlandse gerechten zijn vaak relatief eenvoudig en voedzaam, zoals pap, Goudse kaas, pannenkoek, snert en stamppot.',
    ],
    [
        'name' => 'Mediterraans',
        'description' =>
        'De mediterrane keuken is de keuken van het Middellandse Zeegebied en bestaat onder andere uit de tientallen verschillende keukens uit 
        Marokko,Tunesie, Spanje, Italië, Albanië en Griekenland en een deel van het zuiden van Frankrijk (zoals de Provençaalse keuken en de keuken van Roussillon).',
    ],
];

$users = [
    [
        'username' => 'admin',
        'password' => password_hash('admin', PASSWORD_BCRYPT),
    ],
];

R::setup(
    "mysql:host=$host;dbname=$dbname;charset=$charset",
    $username,
    $password
);

R::wipe('recipes');
R::wipe('kitchens');
R::wipe('users');

$kitchenBeans = [];
foreach ($kitchens as $data) {
    $kitchen = R::dispense('kitchens');
    $kitchen->name = $data['name'];
    $kitchen->description = $data['description'];
    $id = R::store($kitchen);
    $kitchenBeans[] = $id;
}

foreach ($recipes as $data) {
    $recipe = R::dispense('recipes');
    $recipe->name = $data['name'];
    $recipe->type = $data['type'];
    $recipe->level = $data['level'];
    $recipe->kitchens_id = $data['kitchens_id'];
    R::store($recipe);
}

foreach ($users as $data) {
    $user = R::dispense('users');
    $user->username = $data['username'];
    $user->password = $data['password'];
    R::store($user);
}

$all = [
    ['type' => 'kitchen', 'items' => $kitchens, 'label' => 'kitchen'],
    ['type' => 'recipe', 'items' => $recipes, 'label' => 'recipe'],
    ['type' => 'user', 'items' => $users, 'label' => 'user'],
];

foreach ($all as $group) {
    echo "Wiped table " . $group['type'] . PHP_EOL;
}

foreach ($all as $group) {
    $count = count($group['items']);
    $label = $count === 1 ? $group['label'] : $group['label'] . 's';
    echo "Inserted $count $label" . PHP_EOL;
}
