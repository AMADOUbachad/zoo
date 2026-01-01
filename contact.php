 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap-5.3.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./boxicons/css/boxicons.min.css">
    <link rel="shortcut icon" href="./images/zoo.png" type="image/x-icon">
    <script src="./css/bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
    <script src="./js/qrcode.js"></script>
    <title>Contactez-nous</title>
 </head>
 <body style="">
    <main class="contact-main" style="padding: 20px 0px;">
        <div class="container" style="width: 60%; border-radius: 10px; padding: 20px 20px; text-align: center;"><br>
            <a href="index.php" class="" title="cliquez ici pour retourner sur la page d'accueil"><button style="background-color: #1ea12d; border: none;" class="bx bx-arrow-back"></button></a>
            <div class="row">
                <div class="col-md-2"></div>
                <div class="formulaire col-md-8">
                    <h4 class="text-center" style="color: #1ea12d;">Contactez-nous et laissez un message</h4>
                    <form action="" method="post" role="form" >
                        <div class="row" style="padding: 0px 10px;">
                            <div class="form-group col-md-6" style="margin-top: 20px; padding: 10px 2px;">
                            <input type="text" class="form-control" name="nom" placeholder="Votre nom *" style="height: 60px; border-radius: 2px; padding: 0px 20px;" id="" required>
                            </div>
                            <div class="form-group col-md-6" style="margin-top: 20px; padding: 10px 2px;">
                                <input type="text" class="form-control" name="prenom" placeholder="Votre prenom *" style="height: 60px; border-radius: 2px; padding: 0px 20px;" id="" required>
                            </div>
                        </div>
                        <div class="form-group col-md-12" style="margin-top: 20px; padding: 10px 0px;">
                            <input type="email" class="form-control" name="email" placeholder="Votre email *" style="height: 60px; border-radius: 2px; padding: 0px 20px;" id="" required>
                        </div>
                        <div class="form-group col-md-12" style="margin-top: 20px; padding: 10px 0px;">
                            <textarea class="form-control" name="commentaire" id="" cols="20" rows="10" placeholder="Laisser un message *"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-sm-12" style="margin-top: 15px; text-align: center;">
                                <input type="reset" value="Annuler" class="reset">
                                <input type="submit" value="Envoyer" class="submit" name="valider">
                            </div>
                        </div>
                    </form>
                    <p>
                    <?php 
                            $bdd = new PDO('mysql:host=localhost;dbname=afric;charsetutf8;', 'root', '');

                                if (isset($_POST['valider'])) {
                                # code...
                                $nom = htmlspecialchars($_POST['nom']);
                                $prenom = htmlspecialchars($_POST['prenom']);
                                $email = htmlspecialchars($_POST['email']);
                                $message = htmlspecialchars($_POST['commentaire']);

                                $insereLapprenant= $bdd->prepare('INSERT INTO informations(nom, prenom, email, message)
                                VALUES(?,?,?,?)');
                                $insereLapprenant->execute(array($nom,$prenom,$email, $message));
                                echo "succès....";

                            }
                    ?>
                    </p>
                </div>
                <div class="col-md-2"></div>
            </div>
        </div>
    </main>
 </body>
        <footer>
            <div class="foot-div">
                <p>Je suis la pour la resiliation des mafrchant et je ne tolaire personne </p>
            </div>
        </footer>
 </html>

 bonjour oui c'est comment 
