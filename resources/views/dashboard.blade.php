<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Eficiência de Produção (Planta A)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4">Dashboard - Eficiência de Produção (Planta A) — Janeiro/2026</h1>
            <form method="get" class="form-inline">
                <label class="mr-2">Linha:</label>
                <select name="line" class="form-control mr-2">
                    <option value="">Todas</option>
                    @foreach ($lines as $line)
                        <option value="{{ $line }}" @if ($selected == $line) selected @endif>
                            {{ $line }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary">Filtrar</button>
                <a href="{{ route('dashboard') }}" class="btn btn-link ml-2">Limpar</a>
            </form>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Linha do produto</th>
                                <th class="text-right">Quantidade produzida</th>
                                <th class="text-right">Quantidade de defeitos</th>
                                <th class="text-right">Eficiência (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $row)
                                <tr>
                                    <td>{{ $row['product_line'] }}</td>
                                    <td class="text-right">{{ number_format($row['produced']) }}</td>
                                    <td class="text-right">{{ number_format($row['defects']) }}</td>
                                    <td class="text-right">{{ $row['efficiency'] }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Nenhum dado encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <p class="text-muted mt-3 small">Nota: eficiência calculada como (produzida - defeitos) / produzida * 100.</p>
    </div>
</body>

</html>
