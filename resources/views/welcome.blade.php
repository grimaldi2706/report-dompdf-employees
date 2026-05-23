<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Empleados</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;600&family=IBM+Plex+Sans:wght@300;400;600;700&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:     #0f0f0f;
            --paper:   #f5f2eb;
            --accent:  #c8392b;
            --muted:   #7a7165;
            --rule:    #d4cfc6;
            --success: #1a6b3c;
            --warning: #b35a00;
        }

        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
        }

        /* ── HEADER ── */
        .report-header {
            max-width: 900px;
            margin: 0 auto 2.5rem;
            border-bottom: 3px solid var(--ink);
            padding-bottom: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
        }

        .brand { display: flex; flex-direction: column; }
        .brand-name {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--accent);
        }
        .report-title {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -.02em;
        }
        .report-meta {
            text-align: right;
            font-family: 'IBM Plex Mono', monospace;
            font-size: .72rem;
            color: var(--muted);
            line-height: 1.8;
        }

        /* ── KPI STRIP ── */
        .kpi-strip {
            max-width: 900px;
            margin: 0 auto 2.5rem;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: .75rem;
        }
        .kpi {
            background: var(--ink);
            color: var(--paper);
            padding: 1.25rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .kpi::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: var(--accent);
        }
        .kpi-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #aaa;
            margin-bottom: .35rem;
        }
        .kpi-value {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.6rem;
            font-weight: 600;
            line-height: 1;
        }
        .kpi-sub {
            font-size: .7rem;
            color: #888;
            margin-top: .3rem;
        }

        /* ── TABLE ── */
        .table-wrapper {
            max-width: 900px;
            margin: 0 auto 2rem;
            border: 1.5px solid var(--ink);
        }
        .table-header {
            background: var(--ink);
            color: var(--paper);
            padding: .75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-header h2 {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .table-header span {
            font-family: 'IBM Plex Mono', monospace;
            font-size: .7rem;
            color: #aaa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .85rem;
        }
        thead th {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            padding: .7rem 1.5rem;
            border-bottom: 1.5px solid var(--rule);
            text-align: left;
        }
        thead th.num { text-align: right; }

        tbody tr {
            border-bottom: 1px solid var(--rule);
            transition: background .12s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(15,15,15,.04); }

        td {
            padding: .75rem 1.5rem;
            vertical-align: middle;
        }
        td.num {
            font-family: 'IBM Plex Mono', monospace;
            text-align: right;
            font-size: .8rem;
        }

        .badge {
            display: inline-block;
            padding: .2rem .6rem;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 2px;
        }
        .badge-ok    { background: #d4edda; color: var(--success); }
        .badge-warn  { background: #fff3cd; color: var(--warning); }
        .badge-err   { background: #fde9e7; color: var(--accent);  }

        .product-cell { display: flex; flex-direction: column; gap: .1rem; }
        .product-name { font-weight: 600; }
        .product-sku  { font-family: 'IBM Plex Mono', monospace; font-size: .68rem; color: var(--muted); }

        /* ── TOTALS ROW ── */
        .totals-row td {
            background: var(--ink);
            color: var(--paper);
            font-weight: 700;
            border-top: 2px solid var(--accent);
        }
        .totals-row td.num {
            font-family: 'IBM Plex Mono', monospace;
            color: var(--paper);
        }

        /* ── FOOTER ── */
        .report-footer {
            max-width: 900px;
            margin: 2.5rem auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--rule);
            padding-top: 1rem;
        }
        .report-footer p {
            font-size: .7rem;
            color: var(--muted);
            font-family: 'IBM Plex Mono', monospace;
        }

        /* ── PDF BUTTON ── */
        .actions {
            max-width: 900px;
            margin: 0 auto 1.5rem;
            display: flex;
            justify-content: flex-end;
            gap: .75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .6rem 1.2rem;
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            border: 2px solid var(--ink);
            transition: background .15s, color .15s;
        }
        .btn-primary { background: var(--ink); color: var(--paper); }
        .btn-primary:hover { background: var(--accent); border-color: var(--accent); }
        .btn-ghost { background: transparent; color: var(--ink); }
        .btn-ghost:hover { background: var(--ink); color: var(--paper); }

        @media print {
            .actions { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body>
    {{-- ── HEADER ── --}}
    <div class="report-header">
        <div class="brand">
            <span class="brand-name">Grimaldi S.A.S.</span>
            <h1 class="report-title">Reporte<br>de Empleados</h1>
        </div>
        <div class="report-meta">
            <div>Generado: {{ date('d/m/Y H:i') }}</div>
        </div>
    </div>

    {{-- ── KPIs ── --}}
    <div class="kpi-strip">
        <div class="kpi">
            <div class="kpi-label">Total de Empleados</div>
            <div class="kpi-value">{{ $info['countUsers'] }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Promedio de Salario</div>
            <div class="kpi-value">{{ $info['avgSalary'] }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Salario Total</div>
            <div class="kpi-value">{{ $info['sumSalary'] }}</div>
        </div>
    </div>

    {{-- ── ACCIONES ── --}}
    <div class="actions">
        <a class="btn btn-primary"  onclick="window.print()">
            ↓ Exportar PDF
        </a>
        <a href="/" class="btn btn-ghost">
            ↺ Actualizar
        </a>
    </div>

    {{-- ── TABLA ── --}}
    <div class="table-wrapper">
        <div class="table-header">
            <h2>Detalle de transacciones</h2>
            
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Cargo</th>
                    <th>estado</th>
                    <th>Salario</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $key => $values)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $values['nombre'] }}</td>
                    <td>{{ $values['cedula'] }}</td>
                    <td>
                        <div class="product-cell">
                            <span class="product-name">{{ $values['cargo'] }}</span>
                            <span class="product-sku">{{ $values['departamento'] }}</span>
                        </div>
                    </td> 
                    <td>{{ $values['estado'] }}</td>
                    <td>{{ $values['salario'] }}</td>
                       
                </tr>
                @endforeach
                <tr class="totals-row">
                    <td colspan="3" style="color:#aaa;font-size:.7rem;letter-spacing:.08em;text-transform:uppercase;">
                        Salario Total
                    </td>
                    <td colspan="2"></td>
                    <td class="num">{{ $info['sumSalary'] }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ── FOOTER ── --}}
    <div class="report-footer">
        <p>Desarrollado por Grimaldi Cuaical Gomez</p>
        <p>Grimaldi S.A.S. · NIT 900.000.000-0</p>
    </div>

</body>
</html>
