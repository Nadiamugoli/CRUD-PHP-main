<?php
require_once "includes/bd.php";
require_once "includes/head.php";

$erreur = null;
$etudiant = null;

$nom = $postnom = $prenom = $age = '';
$id_cache = 0; // Ajouté pour initialiser la variable proprement

if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0) {
    $id = (int)$_GET['id'];
    $id_cache = $id; // On stocke l'ID valide pour le formulaire

    try {
        $stmt = $db->prepare("SELECT * FROM etudiant WHERE id = :id");
        $stmt->execute(array('id' => $id));
        $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($etudiant) {
            $nom = $etudiant['Nom'];
            $postnom = $etudiant['Postnom'];
            $prenom = $etudiant['Prenom'];
            $age = $etudiant['Age'];
        } else {
            $erreur = "L'étudiant demandé n'existe pas.";
        }
    } catch(PDOException $e) {
        $erreur = "Erreur lors de la récupération des données de l'étudiant.";
    }
} else {
    // Si aucun bouton 'modifier' cliqué et aucun ID dans l'URL, retour à la liste
    if(!isset($_POST['modifier'])) {
        header("Location: index.php");
        exit();
    }
}

// TRAITEMENT (SANS LES ??)
if(isset($_POST['modifier'])) {
    // Utilisation de isset() à l'ancienne, compatible PHP 5
    $id_cache = isset($_POST['id_etudiant']) ? (int)$_POST['id_etudiant'] : 0;
    
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $postnom = isset($_POST['postnom']) ? trim($_POST['postnom']) : '';
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $age = isset($_POST['age']) ? trim($_POST['age']) : '';

    if($id_cache <= 0) {
        $erreur = "ID invalide pour la modification.";
    } elseif(empty($nom) || empty($postnom) || empty($prenom) || empty($age)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!is_numeric($age) || $age <= 0) {
        $erreur = "L'âge doit être un nombre positif valide.";
    } else {
        try {
            $stmt = $db->prepare("UPDATE etudiant SET Nom = ?, Postnom = ?, Prenom = ?, Age = ? WHERE id = ?");
            // Remplacement de la syntaxe raccourcie des tableaux [...] par array(...) pour être sûr 
            $result = $stmt->execute(array($nom, $postnom, $prenom, $age, $id_cache));
            
            if ($result) {
                header("Location: index.php");
                exit();
            } else {
                $erreur = "Une erreur est survenue lors de l'enregistrement de la modification.";
            }
        } catch(PDOException $e) {
            $erreur = "Erreur de base de données. Impossible de modifier.";
        }
    }
}
?>

<body>
<div class="container mt-4">
    <div class="row pt-2">
        <div class="col-md-8 mx-auto">
            <h2 class="mb-4">Modifier un étudiant</h2>

            <?php if ($erreur): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="">
                        <!-- PLUS DE ?? ICI NON PLUS (LIGNE 100) -->
                        <input type="hidden" name="id_etudiant" value="<?php echo htmlspecialchars((string)$id_cache, ENT_QUOTES, 'UTF-8'); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Postnom <span class="text-danger">*</span></label>
                            <input type="text" name="postnom" class="form-control" value="<?php echo htmlspecialchars($postnom, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" name="prenom" class="form-control" value="<?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Âge <span class="text-danger">*</span></label>
                            <input type="number" name="age" class="form-control" min="1" value="<?php echo htmlspecialchars((string)$age, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" name="modifier" class="btn btn-warning px-4 text-dark font-weight-bold">Mettre à jour</button>
                            <a href="index.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
