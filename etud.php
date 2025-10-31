<?php
$servername = "localhost";
$username = "root";
$password = "ayouweb2020*";
$dbname = "isetke";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<div class='msg error'>Échec de la connexion : " . $conn->connect_error . "</div>");
}

function etudAdd($conn) {
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['ajouter'])) {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $age = (int)$_POST['age'];
        $email = $_POST['email'];
        $mot_de_passe = $_POST['mot_de_passe'];

        $sql = "INSERT INTO etudiants (nom, prenom, age, email, mot_de_passe)
                VALUES ('$nom', '$prenom', $age, '$email', '$mot_de_passe')";
        if ($conn->query($sql) === TRUE) {
            echo "<div class='msg success'>Étudiant ajouté avec succès.</div>";
        } else {
            echo "<div class='msg error'>Erreur : " . $conn->error . "</div>";
        }
    }
}

function etudDelete($conn) {
    if (isset($_GET['supprimer'])) {
        $email = $_GET['supprimer'];
        $sql = "DELETE FROM etudiants WHERE email='$email'";
        if ($conn->query($sql) === TRUE) {
            echo "<div class='msg success'>Suppression réussie.</div>";
        } else {
            echo "<div class='msg error'>Erreur : " . $conn->error . "</div>";
        }
    }
}

function etudEdit($conn) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier'])) {
        $ancien_email = $_POST['ancien_email'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $age = (int)$_POST['age'];
        $email = $_POST['email'];
        $mot_de_passe = $_POST['mot_de_passe'];

        $sql = "UPDATE etudiants 
                SET nom='$nom', prenom='$prenom', age=$age, email='$email', mot_de_passe='$mot_de_passe' 
                WHERE email='$ancien_email'";
        if ($conn->query($sql) === TRUE) {
            echo "<div class='msg success'>Modification réussie.</div>";
        } else {
            echo "<div class='msg error'>Erreur : " . $conn->error . "</div>";
        }
    }
}

$action = $_GET['action'] ?? '3';
$modifier = $_GET['modifier'] ?? '';
$supprimer = $_GET['supprimer'] ?? '';

switch ($action) {
    case '0': 
        etudAdd($conn);
        break;
    case '1': 
        etudEdit($conn);
        break;
    case '2': 
        etudDelete($conn);
        break;
    case '3': 
        break;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Étudiants</title>
<style>
body { font-family: Arial; margin: 20px; }
h1, h2 { color: #333; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
tr:nth-child(even) { background-color: #f9f9f9; }
.btn { padding: 6px 12px; border: 1px solid #ccc; text-decoration: none; margin: 2px; display: inline-block; }
.btnAj { background-color: #2196F3; color: white; }
.btnM { background-color: #4CAF50; color: white; }
.btnS { background-color: #f44336; color: white; }
.btnAn { background-color: #ff9800; color: white; }
.msg { padding: 8px; margin: 10px 0; border-radius: 4px; }
.success { background-color: #d4edda; color: #155724; }
.error { background-color: #f8d7da; color: #721c24; }
</style>
</head>
<body>
<h1>Gestion des Étudiants</h1>
<p class='msg success'>Connexion réussie</p>

<a href="?action=0" class="btn btnAj">Ajouter un étudiant</a>

<?php if ($action == '0'): ?>
<h2>Ajouter un étudiant</h2>
<form method="POST" action="?action=0">
    <label>Nom:</label><input type="text" name="nom" required><br>
    <label>Prénom:</label><input type="text" name="prenom" required><br>
    <label>Âge:</label><input type="number" name="age" required><br>
    <label>Email:</label><input type="email" name="email" required><br>
    <label>Mot de passe:</label><input type="text" name="mot_de_passe" required><br>
    <button type="submit" name="ajouter" class="btnAj">Ajouter</button>
    <a href="?" class="btnAn">Annuler</a>
</form>

<?php elseif (!empty($modifier)): ?>
<?php
$sql = "SELECT * FROM etudiants WHERE email='$modifier'";
$result = $conn->query($sql);
if ($result->num_rows > 0):
$etudiant = $result->fetch_assoc();
?>
<h2>Modifier l'étudiant</h2>
<form method="POST" action="?action=1">
    <input type="hidden" name="ancien_email" value="<?php echo $etudiant['email']; ?>">
    <label>Nom:</label><input type="text" name="nom" value="<?php echo $etudiant['nom']; ?>" required><br>
    <label>Prénom:</label><input type="text" name="prenom" value="<?php echo $etudiant['prenom']; ?>" required><br>
    <label>Âge:</label><input type="number" name="age" value="<?php echo $etudiant['age']; ?>" required><br>
    <label>Email:</label><input type="email" name="email" value="<?php echo $etudiant['email']; ?>" required><br>
    <label>Mot de passe:</label><input type="text" name="mot_de_passe" value="<?php echo $etudiant['mot_de_passe']; ?>" required><br>
    <button type="submit" name="modifier" class="btnM">Modifier</button>
    <a href="?" class="btnAn">Annuler</a>
</form>
<?php else: ?>
<p class='msg error'>Étudiant non trouvé.</p>
<?php endif; ?>
<?php endif; ?>

<h2>Liste des Étudiants</h2>
<?php
$sql = "SELECT nom, prenom, age, email, mot_de_passe FROM etudiants";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>Nom</th><th>Prénom</th><th>Âge</th><th>Email</th><th>Mot de passe</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nom']}</td>
                <td>{$row['prenom']}</td>
                <td>{$row['age']}</td>
                <td>{$row['email']}</td>
                <td>{$row['mot_de_passe']}</td>
                <td>
                    <a href='?modifier={$row['email']}' class='btn btnM'>Modifier</a>
                    <a href='?action=2&supprimer={$row['email']}' class='btn btnS' onclick='return confirm(\"Supprimer cet étudiant ?\")'>Supprimer</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>Aucun étudiant trouvé.</p>";
}
$conn->close();
?>
</body>
</html>
