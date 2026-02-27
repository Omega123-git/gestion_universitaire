<?php
$pdo = new PDO("mysql:host=localhost;dbname=gestion_universitaire","root","");

$resultat=null;
$message="";

if(isset($_POST['chercher'])){

$req=$pdo->prepare("SELECT * FROM utilisateurs
WHERE nom=? AND prenom=? AND motdepasse=? AND role='etudiant'");

$req->execute([
$_POST['nom'],
$_POST['prenom'],
$_POST['motdepasse']
]);

$resultat=$req->fetch();

if(!$resultat){
$message="Informations incorrectes ❌";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Consultation</title>

<style>

body{
font-family:Arial;
background:#eef2f7;
padding:40px;
}

h2{
text-align:center;
background:#2c3e50;
color:white;
padding:15px;
border-radius:8px;
}

form{
background:white;
width:400px;
margin:auto;
padding:20px;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

input[type=submit]{
background:#3498db;
color:white;
border:none;
font-weight:bold;
cursor:pointer;
}

table{
margin:auto;
margin-top:30px;
border-collapse:collapse;
width:70%;
background:white;
}

th{
background:#34495e;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
}

tr:nth-child(even){
background:#f2f2f2;
}

.error{
color:red;
text-align:center;
font-weight:bold;
margin-top:15px;
}

</style>
</head>

<body>

<h2>CONSULTATION DES NOTES</h2>

<form method="POST">
Nom
<input name="nom" required>

Prénom
<input name="prenom" required>

Mot de passe
<input type="password" name="motdepasse" required>

<input type="submit" name="chercher" value="Voir notes">
</form>

<?php if($message){ ?>
<p class="error"><?= $message ?></p>
<?php } ?>

<?php if($resultat){ ?>

<table border="1">
<tr>
<th>Nom</th>
<th>Prénom</th>
<th>CC</th>
<th>Examen</th>
<th>Moyenne</th>
<th>Présence</th>
</tr>

<tr>
<td><?= $resultat['nom'] ?></td>
<td><?= $resultat['prenom'] ?></td>
<td><?= $resultat['cc'] ?></td>
<td><?= $resultat['examen'] ?></td>
<td><?= $resultat['moyenne'] ?></td>
<td><?= $resultat['presence'] ?></td>
</tr>

</table>

<?php } ?>

</body>
</html>