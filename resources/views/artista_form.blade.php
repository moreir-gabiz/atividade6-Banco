<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Artista</title>
</head>
<body>
    <h1>Cadastrar Novo Artista</h1>

    <form action="{{ route('artista.store') }}" method="POST">
        @csrf
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Gênero:</label><br>
        <input type="text" name="genero"><br><br>

        <label>País de origem:</label><br>
        <input type="text" name="pais_origem"><br><br>

        <button type="submit">Salvar</button>
    </form>
</body>
</html>
