<!DOCTYPE html>
<html>
<head>
    <title>Modifier Formation</title>
</head>
<body>

<h2>Modifier Formation</h2>

<form method="POST" action="/formations/{{ $formation->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="titre_ar" value="{{ $formation->titre_ar }}"><br><br>
    <input type="text" name="titre_fr" value="{{ $formation->titre_fr }}"><br><br>

    <textarea name="description_ar">{{ $formation->description_ar }}</textarea><br><br>
    <textarea name="description_fr">{{ $formation->description_fr }}</textarea><br><br>

    <button type="submit">Modifier</button>
</form>

</body>
</html>