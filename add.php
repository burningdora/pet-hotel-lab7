<?php
require_once 'vendor/autoload.php';
require_once 'src/Database.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader('templates');
$twig = new Environment($loader, ['cache' => false]);

try {
    $db = new Database();
    $pdo = $db->getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare("INSERT INTO pets (name, type, breed, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['type'],
            $_POST['breed'],
            $_POST['price']
        ]);
        header('Location: index.php');
        exit;
    }

    echo $twig->render('add.html.twig', ['title' => 'Добавить гостя']);

} catch (Exception $e) {
    echo "Ой! Что-то пошло не так: " . $e->getMessage();
}