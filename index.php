<?php

require __DIR__ . '/vendor/autoload.php';

use App\Controllers\BookController;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';

    $controller = new BookController();
    $controller->addBook($title, $author);
} else {
    require __DIR__ . '/app/Views/book_form.php';
}