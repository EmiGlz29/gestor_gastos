<!DOCTYPE html>
<html>
<head>
    <title>Reporte Mensual de Gastos</title>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif;">
    <h1>Reporte Mensual de Gastos - {{ $mes }}</h1>
    <p>Usuario: {{ $usuario->name }}</p>
    <p>Total Gastos: {{ $total }}</p>
    @if ($gastos->count()==0)
        <p>No se registraron gastos este mes.</p>
    @else
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Forma de pago</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->fecha->format('d/m/Y') }}</td>
                        <td>{{ $gasto->descripcion }}</td>
                        <td>{{ $gasto->forma_de_pago }}</td>
                        <td>${{ number_format($gasto->monto, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <p style="margin-top: 20px;">
        <a href="{{ route('gastos.index') }}">Ver todos los gastos en sistema</a>
</body>
</html>