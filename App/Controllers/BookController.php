<?php

namespace App\Controllers;

use App\Models\Book;
use Throwable;

class BookController {
    public function addBook(string $title, string $author) {
        try {
            $book = new Book($title, $author);
            $this->renderView($book);
        } catch (Throwable $e) {
            $logMessage = date('Y-m-d H:i:s') . ' - Error: ' . $e->getMessage() . PHP_EOL;
            file_put_contents(__DIR__ . '/../../error.log', $logMessage, FILE_APPEND);
            
            echo "<div style='color: red;'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
        } finally {
            echo "<hr>Proses pemrosesan buku selesai.";
        }
    }

    private function renderView(Book $book) {
        require __DIR__ . '/../Views/book_view.php';
    }
}