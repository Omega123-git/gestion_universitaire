<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$pdo = new PDO("mysql:host=localhost;dbname=gestion_universitaire","root","");

// ================= INSCRIPTION ETUDIANT =================
if(isset($_POST['inscrire_etudiant'])){

$req=$pdo->prepare("INSERT INTO utilisateurs
(role,nom,prenom,sexe,age,telephone,motdepasse)
VALUES('etudiant',?,?,?,?,?,?)");

$req->execute([
$_POST['nom'],
$_POST['prenom'],
$_POST['sexe'],
$_POST['age'],
$_POST['telephone'],
$_POST['motdepasse']
]);

echo "<p class='success'>Etudiant inscrit</p>";
}

// ================= INSCRIPTION PROF =================
if(isset($_POST['inscrire_prof'])){

$req=$pdo->prepare("INSERT INTO utilisateurs
(role,nom,prenom,motdepasse)
VALUES('professeur',?,?,?)");

$req->execute([
$_POST['nom_prof'],
$_POST['prenom_prof'],
$_POST['mdp_prof']
]);

echo "<p class='success'>Professeur inscrit</p>";
}

// ================= CONNEXION DE =================
if(isset($_POST['connexion_de'])){

$req=$pdo->prepare("SELECT * FROM utilisateurs
WHERE role='DE' AND motdepasse=?");

$req->execute([$_POST['mdp_de']]);

if($req->rowCount()>0){
echo "<p class='success'>DE connecté</p>";
}else{
echo "<p class='error'>Mot de passe incorrect</p>";
}
}

// ================= ASSIGNATION =================
if(isset($_POST['assigner']) && isset($_POST['etudiants'])){

$prof=$_POST['professeur'];

foreach($_POST['etudiants'] as $id){

$req=$pdo->prepare("UPDATE utilisateurs
SET professeur=?
WHERE id=? AND role='etudiant'");

$req->execute([$prof,$id]);
}

echo "<p class='success'>Assignation réussie</p>";
}

// ================= NOTES =================
if(isset($_POST['noter']) && isset($_POST['etudiant_id'])){

foreach($_POST['etudiant_id'] as $i=>$id){

$cc=$_POST['cc'][$i];
$ex=$_POST['examen'][$i];
$presence=$_POST['presence'][$i];

$moyenne=(($cc*40)+($ex*60))/100;

$req=$pdo->prepare("UPDATE utilisateurs
SET cc=?,examen=?,moyenne=?,presence=?
WHERE id=?");

$req->execute([$cc,$ex,$moyenne,$presence,$id]);
}

echo "<p class='success'>Notes enregistrées</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Gestion Universitaire</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

h2{
background:#2c3e50;
color:white;
padding:10px;
border-radius:6px;
}

form{
background:white;
padding:15px;
margin-bottom:25px;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input,select{
width:100%;
padding:8px;
margin:6px 0;
border-radius:5px;
border:1px solid #ccc;
}

input[type=submit]{
background:#3498db;
color:white;
border:none;
font-weight:bold;
cursor:pointer;
}

input[type=submit]:hover{
background:#2980b9;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th{
background:#34495e;
color:white;
padding:10px;
}

td{
padding:8px;
text-align:center;
}

tr:nth-child(even){
background:#f2f2f2;
}

.success{
color:green;
font-weight:bold;
}

.error{
color:red;
font-weight:bold;
}

a{
background:#27ae60;
color:white;
padding:10px;
text-decoration:none;
border-radius:5px;
}

</style>
</head>

<body>

<h2>INSCRIPTION ETUDIANT</h2>
<form method="POST">
Nom <input name="nom" required>
Prénom <input name="prenom" required>
Sexe <input name="sexe">
Age <input name="age">
Téléphone <input name="telephone">
Mot de passe <input type="password" name="motdepasse" required>
<input type="submit" name="inscrire_etudiant">
</form>

<h2>INSCRIPTION PROFESSEUR</h2>
<form method="POST">
Nom <input name="nom_prof" required>
Prénom <input name="prenom_prof" required>
Mot de passe <input type="password" name="mdp_prof" required>
<input type="submit" name="inscrire_prof">
</form>

<h2>CONNEXION DE</h2>
<form method="POST">
Mot de passe DE
<input type="password" name="mdp_de">
<input type="submit" name="connexion_de">
</form>

<h2>ASSIGNATION (DE)</h2>

<form method="POST">

Professeur :
<select name="professeur">
<?php
$profs=$pdo->query("SELECT * FROM utilisateurs WHERE role='professeur'");
foreach($profs as $p){
echo "<option value='{$p['nom']}'>{$p['nom']} {$p['prenom']}</option>";
}
?>
</select>

<h3>Choisir étudiants</h3>

<?php
$et=$pdo->query("SELECT * FROM utilisateurs WHERE role='etudiant'");
foreach($et as $e){
echo "<input type='checkbox' name='etudiants[]' value='{$e['id']}'>
{$e['nom']} {$e['prenom']}<br>";
}
?>

<br>
<input type="submit" name="assigner" value="Assigner">
</form>

<h2>NOTES (PROFESSEUR)</h2>

<form method="POST">

<table border="1">
<tr>
<th>Nom</th>
<th>Prénom</th>
<th>CC</th>
<th>Examen</th>
<th>Moyenne</th>
<th>Présence</th>
</tr>

<?php
$et=$pdo->query("SELECT * FROM utilisateurs WHERE role='etudiant'");
foreach($et as $e){

echo "<tr>";
echo "<td>{$e['nom']}</td>";
echo "<td>{$e['prenom']}</td>";

echo "<td><input type='number' name='cc[]' value='{$e['cc']}'></td>";
echo "<td><input type='number' name='examen[]' value='{$e['examen']}'></td>";
echo "<td>{$e['moyenne']}</td>";

echo "<td>
<select name='presence[]'>
<option ".($e['presence']=='Présent'?'selected':'').">Présent</option>
<option ".($e['presence']=='Absent'?'selected':'').">Absent</option>
</select>
</td>";

echo "<input type='hidden' name='etudiant_id[]' value='{$e['id']}'>";
echo "</tr>";
}
?>

</table>

<br>
<input type="submit" name="noter" value="Enregistrer notes">
</form>

<br><br>
<a href="consultation.php">➡ Aller à la consultation</a>

</body>
</html>