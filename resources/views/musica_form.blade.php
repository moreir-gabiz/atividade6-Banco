<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Música</title>
</head>
<body>
    <h1>Cadastrar Nova Música</h1>

    <form action="{{ route('musica.store') }}" method="POST">
        @csrf
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Álbum:</label><br>
        <input type="text" name="album"><br><br>

        <label>Ano de Lançamento:</label><br>
        <input type="number" name="ano_lancamento"><br><br>

        <label>Letra:</label><br>
        <textarea name="letra" rows="8" cols="40" required></textarea><br><br>

        <label>Artista:</label><br>
        <select name="artista_id" required>
            @foreach($artistas as $artista)
                <option value="{{ $artista->id }}">{{ $artista->nome }}</option>
            @endforeach
        </select><br><br>

        <button type="submit">Salvar</button>
    </form>
</body>
</html>
