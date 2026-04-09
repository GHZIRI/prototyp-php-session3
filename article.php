<?php
class Article {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM article");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($title, $contenu) {
        $stmt = $this->pdo->prepare("INSERT INTO article (title, contenu) VALUES (?, ?)");
        return $stmt->execute([$title, $contenu]);
    }
}