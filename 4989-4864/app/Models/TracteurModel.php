<?php
namespace App\Models;


use PDO;

/** Accès à la table tracteur : tout le SQL est ici. */
class TracteurModel
{
    public function __construct(private PDO $db) {}



    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM intervention')->fetchAll();
    }


    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM tracteur WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }


    public function ajouter(string $nom, string $prenom, string $email, string $promo ): void
    {
        $stmt = $this->db->prepare('INSERT INTO tracteur (nom, prenom, email , promo) VALUES (:nom, :prenom, :email, :promo)');
        $stmt->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'    => $email,
            ':promo' => $promo,
        ]);
    }

    public function modifier(string $id, string $nom, string $prenom, string $email, string $promo ): void
    {
        $stmt = $this->db->prepare('UPDATE tracteur SET nom=:nom, prenom=:prenom, email=:email , promo=:promo WHERE id=:id');
        $stmt->execute([
            ':id'    => $id,
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'    => $email,
            ':promo' => $promo,
        ]);
    }

    public function supprimer(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tracteur  WHERE id=:id');
        $stmt->execute([
            ':id'    => $id,
        ]);
    }
}
