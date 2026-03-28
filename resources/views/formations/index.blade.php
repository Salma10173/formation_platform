<!DOCTYPE html>
<html>
<head>
    <title>Formations</title>
</head>
<body>

<a href="/lang/ar">AR</a> | <a href="/lang/fr">FR</a>
<br><br>

<a href="/formations/create"> Ajouter formation</a>

<hr>

@foreach($formations as $formation)
    <h3>
        @if(app()->getLocale() == 'ar')
            {{ $formation->titre_ar }}
        @else
            {{ $formation->titre_fr }}
        @endif
    </h3>

    <p>
        @if(app()->getLocale() == 'ar')
            {{ $formation->description_ar }}
        @else
            {{ $formation->description_fr }}
        @endif
    </p>

    <a href="/formations/{{ $formation->id }}/edit">✏️ Modifier</a>

    <form action="/formations/{{ $formation->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">🗑 Supprimer</button>
    </form>

    <hr>
@endforeach

</body>
</html>