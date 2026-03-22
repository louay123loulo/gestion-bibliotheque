<?php
// Modèle Category - représente une catégorie de livres
class Category
{
    private $id;
    private $title;
    private $description;

    // Constructeur avec paramètres optionnels
    public function __construct($title = null, $description = null)
    {
        $this->title = $title;
        $this->description = $description;
    }

    // -- Getters --
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getDescription() { return $this->description; }

    // -- Setters --
    public function setId($id) { $this->id = $id; }
    public function setTitle($title) { $this->title = $title; }
    public function setDescription($description) { $this->description = $description; }
}