<?php
    include_once "../php_utils/header.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?php echo $css_index ?>">
  <link rel="stylesheet" href="<?php echo $css_style1 ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Mentions légales - RapidC3</title>
  <style>
    body {
      background-color: #f9f9f9;
      color: #333;
    }
    h1, h2 {
      color: #0055a5;
    }
    section {
      margin-bottom: 30px;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    p > a {
      color: #007acc;
      text-decoration: none;
    }
    
    p> a:hover {
      text-decoration: underline;
    }
    
  </style>
</head>
<body>
<?php
    include_once "../php_utils/navbar.php";
?>

  <h1>Mentions légales</h1>

  <section>
    <h2>Éditeur du site</h2>
    <p>Le présent site internet, accessible à l’adresse <strong>www.rapidc3.com</strong>, est édité par la société <strong>RapidC3</strong>,<br>
    SARL au capital de 10 000 €, immatriculée au RCS de Ifs sous le numéro RCS Ifs 123 456 789,<br>
    dont le siège social est situé au :<br>
    📍 10 rue Camille Saint-Saens, 14123 Ifs, France<br>
    📞 Téléphone : +33 (0)1 23 45 67 89<br>
    📧 Email : <a href="mailto:contact@rapidc3.com">contact@rapidc3.com</a><br>
    📌 N° de TVA intracommunautaire : FRXX123456789</p>
  </section>

  <section>
    <h2>Directeur de la publication</h2>
    <p>Monsieur <strong>Lance Armstrong</strong>, en qualité de gérant de RapidC3.</p>
  </section>

  <section>
    <h2>Conception et développement</h2>
    <p>Le site <strong>www.rapidc3.com</strong> a été conçu et développé par la société <strong>NovaDev</strong>. <img src="logtype.jpeg" style="height: 150px;"><br>
    Spécialiste en développement web à haute performance.<br>
    Comme un bon <em>maillot jaune</em>, NovaDev a mené le peloton du code pour vous offrir un site rapide, robuste et bien référencé.<br>
    <p>Ce site a été crée par les employées suivants : </p>
    <p>Ewen BABIN, Adrien BARBET, Lukas BRILLANT, Côme GARDIE POTIER, Nathanaël HEYBERGER, Junior Lombo KIALA, Mael LECAPITAINE & Arthur POIRIER--DUBOIS </p><br>
    📍 22 avenue du Sprint Final, 69000 Lyon<br>
    🌐 <a href="https://www.novadev.fr">www.novadev.fr</a></p>
    <br>
    <h5>Notre histoire</h5>
    <p>NovaDev entreprise née en 2021, quand un groupe d’étudiant passionnés par l’informatique décida de se regrouper autour d’une ambition : rendre le développement web rapide, fiable et moderne.
Partant d’un simple projet étudiant, NovaDev a rapidement gagné en crédibilité auprès de petites entreprises locales. Aujourd’hui, elle collabore avec RAPIDC3, un client souhaitant une solution robuste de gestion de formulaires connectés à une base de données.
    </p>
  </section>

  <section>
    <h2>Propriété intellectuelle</h2>
    <p>Tous les contenus présents sur le site <strong>www.rapidc3.com</strong> (textes, images, graphismes, logo, icônes, etc.) sont la propriété exclusive de <strong>RapidC3</strong>, sauf mention contraire.<br>
    Toute reproduction, distribution, modification ou publication, même partielle, est strictement interdite sans l'autorisation écrite préalable de RapidC3.<br>
    🚴‍♂️ Comme dans le Tour de France, chaque création mérite son podium : respectons les efforts de chacun.</p>
  </section>

  <section>
    <h2>Données personnelles</h2>
    <p>Les données personnelles collectées via le site sont traitées conformément à la législation en vigueur (notamment le RGPD).<br>
    RapidC3 s’engage à ne collecter que les données strictement nécessaires, à les protéger avec rigueur, et à ne jamais les transmettre sans consentement.<br>
    Pour toute demande relative à vos données (consultation, rectification, suppression), vous pouvez nous écrire à : <a href="mailto:dpo@rapidc3.com">dpo@rapidc3.com</a>
    ou vous pouvez scaner ce QR-code : 
    <a href="https://www.youtube.com/watch?v=oARoNHZzE9Q&t=37s" target="_blank"><img src="qrcode.png" alt="qrcode" style="height: 150px; vertical-align: middle; margin-right: 500px;"></a></p>
  </section>

  <section>
    <h2>Cookies</h2>
    <p>Le site peut utiliser des cookies pour améliorer l’expérience utilisateur et effectuer des statistiques de navigation.<br>
    Vous pouvez paramétrer vos préférences via le bandeau de consentement affiché lors de votre première visite.</p>
  </section>

  <section>
    <h2>Responsabilité</h2>
    <p>RapidC3 met tout en œuvre pour fournir des informations fiables, à jour et accessibles. Cependant, la société ne saurait être tenue responsable d’éventuelles erreurs, omissions ou indisponibilités temporaires du site.<br>
    📍 Même les meilleurs coureurs peuvent avoir un coup de mou — merci de votre compréhension.</p>
  </section>

  <section>
    <h2>Droit applicable</h2>
    <p>Les présentes mentions sont régies par le droit français. En cas de litige, les tribunaux compétents seront ceux du ressort du siège social de RapidC3.</p>
  </section>

  <section style="text-align: center;">
 <a href="https://www.letour.fr/fr/landing-page" target="_blank"> <img src="espion.PNG" alt="espion" style="height: 100px;"> </a>
</section>


  <?php
    include_once "../php_utils/footer.php";
?>
</body>
</html>


