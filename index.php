<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Mode Eco</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
<!--code a lancer terminal:php -S localhost:8000-->
<!--localhost:lancer en local , 8000:port-->
    <header>
        <?php include "./header.php" ?>
    </header>

    <section class="sectionHome" id="accueil">
        <div class="imageHome">
            <div class="imgback">
                <img src="./img/back.jpg" alt="Garden View background" class="imgback">
            </div>
        </div>
        <div class="containerItem">
            <div class="messageInsp">
                <h1>Bienvenue dans notre jardin. Ici, nous croyons que la nature est la plus belle des pharmacies et le plus grand des poèmes.</h1>
                <p>L'harmonie entre la fleur qui émerveille et la plante qui soigne.</p>
                <button class="btnservices">
                    <a href="#services">nos services <span class="icon">&#11000;</span></a>
                </button>
            </div>      
        </div>
    </section>
    
    <section id="about" class="sectionAbout space">
        <?php include "./about.php" ?>
    </section>
    
    <section id="services" class="sectionServiceP space">
        <?php include "./service.php" ?>
    </section>
	
	<section id="Contact" class="space">
        <?php include "./contact.php" ?>
    </section>
	
    <section class="cta-section goodByemsg space">
        <h2>Merci de cultiver ce lien avec nous</h2>
        <p>Votre confiance est le plus beau des engrais pour notre projet. En choisissant nos plantes et nos fleurs, vous ne faites pas qu'un achat : vous soutenez une vision plus douce de la vie et un respect profond pour notre terre.</p>
		<p>Prenez soin de vous, tout comme la nature prend soin de nous.</p>
        <button><a href="#services">revoir nos services</a></button>
    </section>
    
    <footer>
        <?php include "./footer.php" ?>
    </footer>
</body>
</html>