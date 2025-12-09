<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sécurité de base
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $objet = htmlspecialchars($_POST["objet"]);
    $message = htmlspecialchars($_POST["message"]);

    // En-têtes du mail
    $to = $email; // Destinataire depuis le formulaire
    $subject = $objet;
    $headers = "From: promo@rapidc3.fr\r\n"; // Remplace par une vraie adresse
    $headers .= "Reply-To: contact@rapidc3.fr\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Corps du message HTML
    $body = "<html><body>";
    $body .= "<h2>Message promotionnel</h2>";
    $body .= "<p><strong>Objet :</strong> {$objet}</p>";
    $body .= "<p><strong>Message :</strong><br>" . nl2br($message) . "</p>";
    $body .= "</body></html>";

    // Envoi du mail
    if (mail($to, $subject, $body, $headers)) {
        echo "📨 Le message a été envoyé avec succès à $to.";
    } else {
        echo "❌ Une erreur s'est produite lors de l'envoi.";
    }
} else {
    echo "❌ Méthode non autorisée.";
}
?>
