<!DOCTYPE html>
<html>
<head>
    <title>Novo Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Cadastrar Aluno</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('alunos.store') }}" method="POST">
        @csrf

        <input type="text" name="nome" class="form-control mb-2" placeholder="Nome">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email">
        <input type="date" name="data_nascimento" class="form-control mb-2">

        <button class="btn btn-success">Salvar</button>
        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</body>
</html>