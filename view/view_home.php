<?php  
session_start();

// IMPORTS
require_once './model/model_players.php';
require_once './view/header.php';
require_once './view/footer.php';
include './utils/utils.php';



class AccueilController {

    private string $title = 'Accueil Players';
    private string $style='./src/style/style-accueil.css';
    private string $message = '';

    private Players $model;
    private Header $header;
    private Footer $footer;

    public function __construct() {

        $this->model = new Players(
            new PDO(
                'mysql:host=localhost;dbname=supergame',
                'root',
                'root',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            )
        );

        // OBLIGATOIRE
        $this->header = new Header();
        $this->footer = new Footer();
    }

    public function signUp() {

        if(isset($_POST['submit'])) {

            if(!empty($_POST['pseudo']) &&
               !empty($_POST['email']) &&
               !empty($_POST['score']) &&
               !empty($_POST['password']) &&
               !empty($_POST['passwordVerify'])) {

                if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {


                    $pseudo = sanitize($_POST['pseudo']);
                    $email = sanitize($_POST['email']);
                    $score = intval($_POST['score']);
                    $password = sanitize($_POST['password']);
                    $passwordVerify = sanitize($_POST['passwordVerify']);

                    if($password === $passwordVerify) {

                        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                        $player = $this->model;
                        $player->setPseudo($pseudo)
                               ->setEmail($email)
                               ->setScore($score)
                               ->setPassword($passwordHash);

                        $exist = $player->getPlayerByEmail($email);

                        if(empty($exist)) {
                            $result = $player->addPlayer();
                            $this->message = $result['message'];
                        } else {
                            $this->message = "Email déjà utilisé.";
                        }

                    } else {
                        $this->message = "Les mots de passe ne correspondent pas.";
                    }

                } else {
                    $this->message = "Email invalide.";
                }

            } else {
                $this->message = "Veuillez remplir tous les champs.";
            }
        }
    }

    public function displayAccueil() {

        $this->signUp();

        echo $this->header
            ->setTitle($this->title)
            ->setStyle($this->style)
            ->renderHeader();


        echo "<h1>Bienvenue sur le Projet Task</h1>

        <h2>Deviens joueur !</h2>

        <form action='' method='post'>
            <label for='pseudo'>Pseudo</label>
            <input type='text' id='pseudo' name='pseudo'>

            <label for='email'>Email</label>
            <input type='text' id='email' name='email'>

            <label for='score'>Score</label>
            <input type='number' id='score' name='score'>

            <label for='password'>Mot de Passe</label>
            <input type='password' id='password' name='password'>

            <label for='passwordVerify'>Retapez le Mot de Passe</label>
            <input type='password' id='passwordVerify' name='passwordVerify'>

            <input type='submit' name='submit' value='submit'>
        </form>

        <p>{$this->message}</p>"; 

        echo $this->footer
            ->setContent("<p>Bienvenue sur l'espace Players</p>")
            ->renderFooter();
    }
}

$accueil = new AccueilController();
$accueil->displayAccueil();
?>
