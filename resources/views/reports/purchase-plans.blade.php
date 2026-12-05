@php
    // Formato sin intl: $1,234.50 y fechas en español.
    $money = fn (float $value): string => '$'.number_format($value, 2);
    $number = fn (int $value): string => number_format($value);
    $date = fn ($value): string => $value->locale('es')->isoFormat('D [de] MMMM [de] YYYY');
    $logo = public_path('resources/ProviderG-logo/ProviderG-logo/png/logo-horizontal-color-600.png');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de planes de compra</title>
    <style>
        @page { margin: 110px 40px 60px 40px; }
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 10px; color: #1f1f24; }
        header { position: fixed; top: -85px; left: 0; right: 0; height: 70px; border-bottom: 2px solid #2B1E6B; }
        header img { height: 34px; }
        header .title { position: absolute; right: 0; top: 4px; text-align: right; }
        header .title h1 { margin: 0; font-size: 15px; color: #2B1E6B; }
        header .title p { margin: 2px 0 0; color: #6b6b76; }
        footer { position: fixed; bottom: -40px; left: 0; right: 0; height: 20px; font-size: 8px; color: #6b6b76; }
        footer .page:after { content: counter(page); }
        h2 { font-size: 12px; color: #2B1E6B; margin: 18px 0 6px; }
        h3 { font-size: 10.5px; margin: 12px 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F5F4F8; text-align: left; font-weight: bold; padding: 5px 6px; border-bottom: 1px solid #d9d7e3; }
        td { padding: 4px 6px; border-bottom: 1px solid #ecebf2; }
        .num { text-align: right; white-space: nowrap; }
        tfoot td { font-weight: bold; border-top: 1px solid #2B1E6B; border-bottom: none; }
        .meta td { border: none; padding: 2px 0; }
        .meta .label { color: #6b6b76; width: 130px; }
        .total-box { margin-top: 14px; padding: 8px 10px; background: #2B1E6B; color: #fff; font-size: 12px; }
        .total-box .num { float: right; }
        .accent { color: #FF6B4A; }
        .empty { padding: 12px; color: #6b6b76; text-align: center; }
    </style>
</head>
<body>
<header>
    <img src="{{ $logo }}" alt="ProviderG">
    <div class="title">
        <h1>Reporte de planes de compra</h1>
        <p>Del {{ $date($report['date_from']) }} al {{ $date($report['date_to']) }}</p>
    </div>
</header>

<footer>
    Generado por {{ $generatedBy }} el {{ $generatedAt->locale('es')->isoFormat('D [de] MMMM [de] YYYY, HH:mm') }}
    <span style="float: right;">Página <span class="page"></span></span>
</footer>

<main>
    <table class="meta">
        <tr>
            <td class="label">Unidades</td>
            <td>
                @foreach ($report['units'] as $unit)
                    {{ $unit['code'] ? $unit['code'].' ('.$unit['name'].')' : $unit['name'] }}@if (! $loop->last)<br>@endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td class="label">Planes incluidos</td>
            <td>{{ $number($report['plans_count']) }} {{ $report['include_drafts'] ? '(incluye borradores)' : '(enviados y entregados)' }}</td>
        </tr>
        <tr>
            <td class="label">Criterio de fecha</td>
            <td>Fecha de registro del plan</td>
        </tr>
    </table>

    @if ($report['plans_count'] === 0)
        <p class="empty">No hay planes de compra registrados en este rango para las unidades seleccionadas.</p>
    @else
        <h2>Costo total por año fiscal</h2>
        <table>
            <thead>
                <tr><th>Año fiscal</th><th class="num">Planes</th><th class="num">Costo total</th></tr>
            </thead>
            <tbody>
                @foreach ($report['by_year'] as $row)
                    <tr><td>{{ $row['fiscal_year'] }}</td><td class="num">{{ $number($row['plans_count']) }}</td><td class="num">{{ $money($row['total']) }}</td></tr>
                @endforeach
            </tbody>
        </table>

        @if (count($report['by_unit']) > 1)
            <h2>Costo total por unidad organizativa</h2>
            <table>
                <thead>
                    <tr><th>Unidad</th><th class="num">Planes</th><th class="num">Costo total</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['by_unit'] as $row)
                        <tr><td>{{ $row['unit'] }}</td><td class="num">{{ $number($row['plans_count']) }}</td><td class="num">{{ $money($row['total']) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h2>Costo total por producto</h2>
        @foreach ($report['by_product'] as $year)
            <h3>Año fiscal {{ $year['fiscal_year'] }}</h3>
            <table>
                <thead>
                    <tr><th>Producto</th><th>Unidad de medida</th><th class="num">Cantidad</th><th class="num">Costo total</th></tr>
                </thead>
                <tbody>
                    @foreach ($year['products'] as $product)
                        <tr>
                            <td>{{ $product['name'] }}</td>
                            <td>{{ $product['unit_of_measure'] }}</td>
                            <td class="num">{{ $number($product['quantity']) }}</td>
                            <td class="num">{{ $money($product['total']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><td colspan="3">Total {{ $year['fiscal_year'] }}</td><td class="num">{{ $money($year['subtotal']) }}</td></tr>
                </tfoot>
            </table>
        @endforeach

        <h2>Planes incluidos</h2>
        <table>
            <thead>
                <tr><th>Año</th><th>Unidad</th><th>Estado</th><th>Registrado</th><th class="num">Productos</th><th class="num">Costo total</th></tr>
            </thead>
            <tbody>
                @foreach ($report['plans'] as $plan)
                    <tr>
                        <td>{{ $plan['fiscal_year'] }}</td>
                        <td>{{ $plan['unit'] }}</td>
                        <td>{{ $plan['status'] }}</td>
                        <td>{{ $plan['created_at']?->format('d/m/Y') }}</td>
                        <td class="num">{{ $number($plan['items_count']) }}</td>
                        <td class="num">{{ $money($plan['total']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            Costo total del reporte <span class="accent">&#9632;</span>
            <span class="num">{{ $money($report['grand_total']) }}</span>
        </div>
    @endif
</main>
</body>
</html>
