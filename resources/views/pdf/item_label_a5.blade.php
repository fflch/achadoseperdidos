<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Etiquetas A5 - Achados e Perdidos</title>
    <style>
        @page {
            size: A5 landscape;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, sans-serif;
            font-weight: bold;
            font-size: 11pt;
        }
        .page {
            width: 210mm;
            height: 148mm;
            position: relative;
            page-break-after: always;
        }
        .page:last-child {
            page-break-after: auto;
        }
        
        .label {
            position: absolute;
            /* border: 1px solid #ccc; /* Descomente para depurar as bordas */
            overflow: hidden;
            box-sizing: border-box;
        }

        .line {
            position: absolute;
            left: 9mm; /* OFFSET_X = 6mm (base) + 3mm (ajuste) = 9mm */
            height: 4mm;
            line-height: 1.2;
            white-space: nowrap;
            width: 25mm; /* Limita a largura para não vazar da etiqueta */
            overflow: hidden;
        }
    </style>
</head>
<body>
    @php
        $LEFT_MARGIN = 9.75;
        $TOP_MARGIN = 18.5;
        
        $LABEL_WIDTH = 37;
        $LABEL_HEIGHT = 23;
        $HORIZONTAL_GAP = 2;
        $VERTICAL_GAP = 0;
        $NUM_COLUMNS = 5;
        
        // Posições Y (baseadas no layout validado)
        $lines_top = [
            0 => 6.5,  // Nome (ou campo 1)
            1 => 10.5, // Registro (ou campo 2)
            2 => 14.5, // Data (ou campo 3)
            3 => 18.5, // Status (ou campo 4)
        ];
    @endphp

    @foreach($chunks as $pageItems)
    <div class="page">
        @foreach($pageItems->values() as $idx => $item)
            @php
                $col = $idx % $NUM_COLUMNS;
                $row = floor($idx / $NUM_COLUMNS);

                $left = $LEFT_MARGIN + ($col * ($LABEL_WIDTH + $HORIZONTAL_GAP));
                $top = $TOP_MARGIN + ($row * ($LABEL_HEIGHT + $VERTICAL_GAP));
                
                $linhas = $item['linhas'];
            @endphp

            <div class="label" style="left: {{ $left }}mm; top: {{ $top }}mm; width: {{ $LABEL_WIDTH }}mm; height: {{ $LABEL_HEIGHT }}mm;">
                @if(isset($linhas[0]) && !empty($linhas[0]))
                    <div class="line" style="top: {{ $lines_top[0] }}mm; font-size: 9pt;">{{ $linhas[0] }}</div>
                @endif
                @if(isset($linhas[1]) && !empty($linhas[1]))
                    <div class="line" style="top: {{ $lines_top[1] }}mm;">{{ $linhas[1] }}</div>
                @endif
                @if(isset($linhas[2]) && !empty($linhas[2]))
                    <div class="line" style="top: {{ $lines_top[2] }}mm;">{{ $linhas[2] }}</div>
                @endif
                @if(isset($linhas[3]) && !empty($linhas[3]))
                    <div class="line" style="top: {{ $lines_top[3] }}mm; font-size: 8pt; color: #555;">{{ $linhas[3] }}</div>
                @endif
            </div>
        @endforeach
    </div>
    @endforeach
</body>
</html>
