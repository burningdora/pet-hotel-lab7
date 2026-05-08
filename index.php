<?php
require_once 'vendor/autoload.php';
require_once 'src/Database.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader('templates');
// Отключаем кэш здесь, чтобы не было ошибок с папками
$twig = new Environment($loader, ['cache' => false]);

// Добавляем фильтр format_price (он нужен твоему list.html.twig)
$twig->addFilter(new \Twig\TwigFilter('format_price', function ($number) {
    return number_format($number, 0, '.', ' ') . ' MDL';
}));

$db = new Database();
$pdo = $db->getConnection();

$query = $pdo->query("SELECT * FROM pets");
$pets = $query->fetchAll(PDO::FETCH_ASSOC);

echo $twig->render('list.html.twig', [
    'title' => 'Отель для питомцев',
    'pets' => $pets
]);