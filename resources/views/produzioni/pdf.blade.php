<!DOCTYPE html>
<html>
<head>
    <title>Report Produzione</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .logo { height: 50px; margin-bottom: 10px; }
        table { w-full; border-collapse: collapse; margin-top: 20px; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { bg-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .totale { margin-top: 20px; text-align: right; font-size: 14px; font-bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        {{-- Usiamo il percorso assoluto per il logo --}}
        <img src="{{ public_path('images/logo.jpg') }}" class="logo">
        <h1>REPORT PRODUZIONE GIORNALIERO</h1>
        <p>Data estrazione: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Commessa</th>
                <th>Articolo</th>
                <th>Operatore</th>
                <th>Pezzi</th>
                <th>Ore</th>
                <th>Resa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produzioni as $p)
            <tr>
                <td>{{ \Carbon\Carbon::parse($p->data)->format('d/m/Y') }}</td>
                <td>{{ $p->commessa->codice ?? 'MAGAZZINO' }}</td>
                <td>{{ $p->tipo->nome ?? '-' }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td style="text-align: right;">{{ number_format($p->pezzi_prodotti, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ $p->ore_impiegate }}</td>
                <td style="text-align: right;">
                    {{ $p->ore_impiegate > 0 ? round($p->pezzi_prodotti / $p->ore_impiegate, 1) : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totale">
        TOTALE PEZZI PRODOTTI: {{ number_format($totalePezzi, 0, ',', '.') }}
    </div>

    <div class="footer">
        TMS - Sistema Gestione Produzione | Pagina <script type="text/php">echo $PAGE_NUM;</script>
    </div>
</body>
</html>
