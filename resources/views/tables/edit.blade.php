<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mesa {{ $table->table_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 8px 12px; border-radius: 4px; text-decoration: none; color: white; cursor: pointer; border: none;}
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Editar Mesa {{ $table->table_number }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tables.update', $table->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Indica que esta é uma requisição PUT para atualização --}}

        <div>
            <label for="table_number">Número da Mesa:</label>
            <input type="number" id="table_number" name="table_number" value="{{ old('table_number', $table->table_number) }}" required min="1">
            @error('table_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="capacity">Capacidade:</label>
            <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $table->capacity) }}" required min="1">
            @error('capacity')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Atualizar Mesa</button>
            <a href="{{ route('tables.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</body>
</html>