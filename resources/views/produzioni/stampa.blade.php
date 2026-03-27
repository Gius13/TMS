<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Stampa Etichetta Pedana #{{ $pedana->id }}</title>
    <style>
        /* Impostazioni fisiche della stampante (es. Zebra, Dymo, Brother) */
        @page {
            size: 89mm 36mm; /* LARGHEZZA x ALTEZZA */
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #000;
        }

        /* Il contenitore dell'etichetta */
        .etichetta {
            width: 89mm;
            height: 36mm;
            box-sizing: border-box;
            padding: 2mm 3mm;
            page-break-after: always; /* Forza il taglio tra le due etichette */
            display: flex;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px dotted #ccc; /* Linea di taglio visiva a schermo */
        }
        .etichetta:last-child { border-bottom: none; }

        /* --- ETICHETTA 1: Testo a Sinistra, Logo a Destra --- */
        .etichetta-1 {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }

        .tipo-text {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            flex: 1;
            padding-right: 2mm;
            word-wrap: break-word;
        }

        .logo-img {
            max-height: 26mm;
            max-width: 45%;
            object-fit: contain;
        }

        /* --- ETICHETTA 2: Dati Tecnici in Colonna --- */
        .etichetta-2 {
            flex-direction: column;
            justify-content: space-between;
            padding-top: 3mm; padding-bottom: 3mm;
        }

        .dato-riga {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9pt;
        }

        .etichetta-valore {
            font-weight: bold;
            font-size: 11pt;
            text-align: right;
        }

        /* --- Stili per la barra dei pulsanti a schermo (non viene stampata) --- */
        @media print {
            .no-print { display: none !important; }
            .etichetta { border-bottom: none; }
        }

        .no-print {
            padding: 10px; background: #1f2937; text-align: center;
            position: fixed; top: 0; width: 100%; color: white; z-index: 1000;
        }
        .btn {
            background: #2563eb; color: white; padding: 8px 16px;
            text-decoration: none; border-radius: 5px; font-weight: bold;
            margin: 0 5px; cursor: pointer; border: none; font-size: 14px;
        }
        .btn:hover { opacity: 0.9; }

    </style>
</head>
<body onload="apriStampa()">

    <div class="no-print">
        <button onclick="window.print()" class="btn">🖨️ Stampa Etichette</button>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('produzioni.index') }}" class="btn" style="background: #4b5563;">Torna all'elenco</a>
        @else
            <a href="{{ route('produzioni.create') }}" class="btn" style="background: #10b981;">+ Nuova Produzione</a>
        @endif
    </div>

    <div class="etichetta etichetta-1">
        <div class="tipo-text">
            {{ $pedana->tipo->nome }}
        </div>
        <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="logo-img">
    </div>

    <div class="etichetta etichetta-2">
        <div class="dato-riga" style="align-items: flex-start;">
            <span>Operatori (ID):</span>
            <span class="etichetta-valore" style="font-size: 10pt; word-break: break-all; max-width: 65%;">
                {{ implode(' - ', $operatoriFinali) }}
            </span>
        </div>

        <div class="dato-riga">
            <span>Data Imballo:</span>
            <span class="etichetta-valore">{{ \Carbon\Carbon::parse($pedana->data)->format('d/m/Y') }}</span>
        </div>

        <div class="dato-riga">
            <span>Contenuto:</span>
            <span class="etichetta-valore" style="font-size: 12pt;">{{ number_format($pedana->pezzi_per_pedana, 0, ',', '.') }} pz.</span>
        </div>
    </div>

    <script>
        function apriStampa() {
            setTimeout(function() {
                window.print();
            }, 500);
        }

        // Questo evento scatta appena l'utente chiude la finestra di dialogo della stampa
        window.onafterprint = function() {
            @if(!auth()->user()->isAdmin())
                window.location.href = "{{ route('produzioni.create') }}";
            @endif
        };
    </script>
</body>
</html>
