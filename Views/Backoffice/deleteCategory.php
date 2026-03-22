<?php
// Suppression d'une catégorie et redirection
include '../../Controllers/CategoryController.php';

$catCtrl = new CategoryController();
if (isset($_GET['id'])) {
    $catCtrl->deleteCategory($_GET['id']);
}
header('Location: categoryList.php');
exit;