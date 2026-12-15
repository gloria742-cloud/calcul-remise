<?php
$prix = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prix = htmlspecialchars($_POST["prix"]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>
    <h1>Calculer une remise de 10 %</h1>

    <form method="post">
        <label for="prix">Prix initial (€) :</label>
        <input type="number" id="prix" name="prix"
               min="0" step="0.01" required>

        <button type="submit">Valider</button>
    </form>

    <?php if ($prix !== "") : ?>
        <p>Prix saisi : <?= $prix ?> €</p>
    <?php endif; ?>
</body>
</html>
