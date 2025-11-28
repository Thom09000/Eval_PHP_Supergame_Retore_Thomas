<?php

class Players {

    // ATTRIBUTS
    private ?int $id = null;
    private ?string $pseudo = null;
    private ?string $email = null;
    private ?int $score = null;
    private ?string $password = null;

    private ?PDO $bdd;

    // CONSTRUCTEUR
    public function __construct(?PDO $bdd){
        $this->bdd = $bdd;
    }

    // GETTERS / SETTERS
    public function getBDD(): ?PDO { return $this->bdd; }
    public function setBDD(?PDO $newBdd): self { $this->bdd = $newBdd; return $this; }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): self { $this->id = $id; return $this; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(?string $pseudo): self { $this->pseudo = $pseudo; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): self { $this->email = $email; return $this; }

    public function getScore(): ?int { return $this->score; }
    public function setScore(?int $score): self { $this->score = $score; return $this; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(?string $password): self { $this->password = $password; return $this; }




    // addPlayer()

    public function addPlayer(): array {

        try {
            $req = $this->bdd->prepare(
                "INSERT INTO players (pseudo, email, score, psswrd) VALUES (?, ?, ?, ?)"
            );

            $req->execute([
                $this->pseudo,
                $this->email,
                $this->score,
                $this->password
            ]);

            return ['message' => "{$this->pseudo} a été enregistré avec succès !"];

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }




    //                getPlayers()

    public function getPlayers(): array {

        try {
            $req = $this->bdd->prepare("SELECT id, pseudo, email, score, psswrd FROM players");
            $req->execute();
            return $req->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }




    //        getPlayerByEmail()

    public function getPlayerByEmail(string $email): array {

        try {
            $req = $this->bdd->prepare(
                "SELECT id, pseudo, email, score, psswrd FROM players WHERE email = ?"
            );

            $req->execute([$email]);
            return $req->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

}

?>