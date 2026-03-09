<?php
include("includes/bd.php");
include("includes/head.php");
?>

<body>
<div class="container mt-4">
    <h2 class="mb-4">Liste des étudiants</h2>

    <a href="inscription.php" class="btn btn-primary mb-3">Ajouter un étudiant</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Postnom</th>
                <th>Prénom</th>
                <th>Age</th>
                <th>Actions</th> <!-- Added the missing column header here -->
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $db->query("SELECT * FROM etudiant ORDER BY id DESC");
            $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($etudiants as $etudiant) {
            ?>
            
            
    <!-- ... LE RESTE DE VOTRE CODE <tr> etc ... -->

            <tr>
                <td><?php echo htmlspecialchars($etudiant['Nom']); ?></td>
                <td><?php echo htmlspecialchars($etudiant['Postnom']); ?></td>
                <td><?php echo htmlspecialchars($etudiant['Prenom']); ?></td>
                <td><?php echo htmlspecialchars($etudiant['Age']); ?></td>
                <td>
                    <a href="modifier.php?id=<?php echo $etudiant['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer.php?id=<?php echo $etudiant['id']; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
