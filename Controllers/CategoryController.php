<?php
require_once(__DIR__ . '/../config.php');
require_once(__DIR__ . '/../Models/Category.php');

// Contrôleur pour gérer les opérations CRUD sur les catégories
class CategoryController
{
    // Ajouter une nouvelle catégorie dans la BDD
    public function addCategory(Category $category)
    {
        $sql = "INSERT INTO category (title, descreption) VALUES (:title, :descreption)";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'title' => $category->getTitle(),
                'descreption' => $category->getDescription()
            ]);
        } catch (Exception $e) {
            echo 'Erreur : ' . $e->getMessage();
        }
    }

    // Récupérer toutes les catégories
    public function listCategories()
    {
        $sql = "SELECT * FROM category";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();

            $categories = [];
            foreach ($result as $row) {
                $cat = new Category($row['title'], $row['descreption']);
                $cat->setId($row['id']);
                $categories[] = $cat;
            }
            return $categories;
        } catch (Exception $e) {
            echo 'Erreur : ' . $e->getMessage();
            return [];
        }
    }

    // Trouver une catégorie par son ID
    public function getCategoryById($id)
    {
        $sql = "SELECT * FROM category WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();
            
            if ($row) {
                $cat = new Category($row['title'], $row['descreption']);
                $cat->setId($row['id']);
                return $cat;
            }
            return null;
        } catch (Exception $e) {
            echo 'Erreur : ' . $e->getMessage();
            return null;
        }
    }

    // Modifier une catégorie existante
    public function updateCategory(Category $category)
    {
        $sql = "UPDATE category SET title = :title, descreption = :descreption WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'title' => $category->getTitle(),
                'descreption' => $category->getDescription(),
                'id' => $category->getId()
            ]);
        } catch (Exception $e) {
            echo 'Erreur : ' . $e->getMessage();
        }
    }

    // Supprimer une catégorie par son ID
    public function deleteCategory($id)
    {
        $sql = "DELETE FROM category WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute(['id' => $id]);
            return true;
        } catch (Exception $e) {
            echo 'Erreur : ' . $e->getMessage();
            return false;
        }
    }
}