<?php
// Suppression d'un livre et redirection
include '../../Controllers/BookController.php';

$bookCtrl = new BookController();
if (isset($_GET['id'])) {
    $bookCtrl->deleteBook($_GET['id']);
}
header('Location: bookList.php?success=1');
exit;