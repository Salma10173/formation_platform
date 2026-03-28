<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Formation</title>
</head>
<body>

<h2>Ajouter Formation</h2>

<form method="POST" action="/formations">
    @csrf

    <input type="text" name="titre_ar" placeholder="Titre AR"><br><br>
    <input type="text" name="titre_fr" placeholder="Titre FR"><br><br>

    <textarea name="description_ar" placeholder="Description AR"></textarea><br><br>
    <textarea name="description_fr" placeholder="Description FR"></textarea><br><br>

    <button type="submit">Enregistrer</button>
</form>

</body>
</html>