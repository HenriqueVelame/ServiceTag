<!DOCTYPE html>
<html>
<head>
    <title>Editar Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Editar Aluno</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('alunos.update', $aluno) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="nome" class="form-control mb-2" value="{{ $aluno->nome }}">
        <input type="email" name="email" class="form-control mb-2" value="{{ $aluno->email }}">
        <input type="date" name="data_nascimento" class="form-control mb-2" value="{{ $aluno->data_nascimento }}">

        <button class="btn btn-success">Atualizar</button>
        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</body>
</html>