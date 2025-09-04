<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Mesa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 8px 12px; border-radius: 4px; text-decoration: none; color: white; cursor: pointer;}
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Cadastrar Nova Mesa</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tables.store') }}" method="POST">
        @csrf
        <div>
            <label for="table_number">Número/Nome da Mesa:</label>
            <input type="text" id="table_number" name="table_number" value="{{ old('table_number') }}" required>
            @error('table_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="capacity">Capacidade:</label>
            <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity') }}" required>
            @error('capacity')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="status">Status Inicial:</label>
            <select id="status" name="status">
                <option value="Disponível" {{ old('status') == 'Disponível' ? 'selected' : '' }}>Disponível</option>
                <option value="Ocupada" {{ old('status') == 'Ocupada' ? 'selected' : '' }}>Ocupada</option>
                <option value="Limpeza" {{ old('status') == 'Limpeza' ? 'selected' : '' }}>Limpeza</option>
                <option value="Reservada" {{ old('status') == 'Reservada' ? 'selected' : '' }}>Reservada</option>
            </select>
            @error('status')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Cadastrar Mesa</button>
            <a href="{{ route('tables.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</body>
</html>