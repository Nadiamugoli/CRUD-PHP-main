<?php
// Inclusion sécurisée
require_once "includes/bd.php";

// Vérifier que l'ID est présent et est un nombre entier valide
if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0) {
    // Nettoyage optionnel mais c'est une bonne habitude
    $id = (int)$_GET['id'];

    try {
        // Préparation et exécution de la requête
        $stmt = $db->prepare("DELETE FROM etudiant WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        // Optionnel : Vous pourriez passer un paramètre dans l'URL pour afficher un message de succès
        // header("Location: index.php?success=deleted");
    } catch(PDOException $e) {
        // En cas d'erreur (ex: étudiant lié à d'autres tables que vous ne pouvez pas supprimer)
        // Vous pourriez rediriger avec un message d'erreur
        // header("Location: index.php?error=delete_failed");
        
        // Pour loguer l'erreur sur le serveur : error_log($e->getMessage());
    }
}

// Dans tous les cas (succès, erreur, ou tentative d'accès à supprimer.php sans ID),
// on redirige proprement vers la liste sans rien afficher.
header("Location: index.php");
exit();
?>
