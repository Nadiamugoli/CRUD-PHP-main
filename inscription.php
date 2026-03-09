<?php
include("includes/bd.php");
include("includes/head.php");

if(isset($_POST['inscrire'])){
    $stmt = $db->prepare("INSERT INTO etudiant(nom, postnom, prenom, age)
                          VALUES(:nom, :postnom, :prenom, :age)");
    $stmt->execute([
        'nom'=>$_POST['nom'],
        'postnom'=>$_POST['postnom'],
        'prenom'=>$_POST['prenom'],
        'age'=>$_POST['age']
    ]);
    header("Location:index.php");
    exit();
}
?>

<body>
<div class="container mt-4">
<h2>Inscription d'un étudiant</h2>

<form method="POST">
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Postnom</label>
        <input type="text" name="postnom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Age</label>
        <input type="number" name="age" class="form-control" required>
    </div>
    <input type="submit" name="inscrire" value="Inscrire" class="btn btn-success">
</form>

<a href="index.php" class="btn btn-secondary mt-3">Retour à la liste</a>
</div>
</body>
</html>