<!DOCTYPE html>
<html>

<head>
    <title>Monitoring Suhu - {{ $unitName }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 9px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #007774;
            padding-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            text-transform: uppercase;
            color: #0d5c5c;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0 0 0;
            color: #555;
            font-size: 11px;
            font-weight: bold;
        }

        .info {
            margin-bottom: 20px;
            background-color: #f0f8f8;
            border: 1px solid #ccebe6;
            border-left: 5px solid #007774;
            padding: 12px;
        }

        .info-table {
            width: 100%;
            font-size: 10px;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .info-label {
            color: #666;
            width: 12%;
        }

        .info-value {
            width: 38%;
            font-weight: bold;
            color: #333;
        }

        .text-brand {
            color: #0d5c5c;
            font-size: 12px;
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table.main-table th,
        table.main-table td {
            border: 1px solid #007774;
            padding: 3px;
            text-align: center;
        }

        table.main-table th {
            background-color: #007774;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        .bg-pagi {
            background-color: #f7fffe;
        }

        .bg-sore {
            background-color: #fff9f9;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-style: italic;
            font-size: 8px;
            color: #888;
        }

        .page-break {
            page-break-after: always;
        }

        .chart-container {
            text-align: center;
            margin: 10px 0;
            border: 1px solid #007774;
            padding: 5px;
            background-color: #fff;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Monitoring Suhu & Kelembaban</h2>
        <p>Rumah Sakit Azra - Sistem Monitoring Suhu</p>
    </div>

    <div class="info">
        <table class="info-table">
            <tr>
                <td class="info-label">Form Monitoring</td>
                <td class="info-value">: {{ $titikName }}</td>
                <td class="info-label">Lokasi</td>
                <td class="info-value">: {{ $lokasiName }}</td>
            </tr>
            <tr>
                <td class="info-label">Unit</td>
                <td class="info-value">: {{ $unitName }}</td>
                <td class="info-label">Periode</td>
                <td class="info-value">: {{ $bulanName }} {{ $tahun }}</span></td>
            </tr>

        </table>
    </div>

    @foreach ($data as $index => $item)
        <div style="margin-top: 15px; page-break-inside: avoid;">
            @php
                $stdText = '';
                if (!is_null($item['standar_min']) && !is_null($item['standar_max'])) {
                    $stdText =
                        ' | Standar: ' . $item['standar_min'] . ' - ' . $item['standar_max'] . ' ' . $item['satuan'];
                } elseif (!is_null($item['standar_min'])) {
                    $stdText = ' | Standar: Min ' . $item['standar_min'] . ' ' . $item['satuan'];
                } elseif (!is_null($item['standar_max'])) {
                    $stdText = ' | Standar: Max ' . $item['standar_max'] . ' ' . $item['satuan'];
                }
            @endphp
            <h4 style="margin-bottom: 8px; color: #0d5c5c; border-left: 4px solid #007774; padding-left: 8px;">
                {{ $index + 1 }}. {{ $item['parameter'] }} ({{ $item['satuan'] }})
                <span style="font-weight: normal; font-size: 11px; color: #666;">{{ $stdText }}</span>
            </h4>

            @if ($item['chart_image'])
                <div class="chart-container">
                    <img src="{{ $item['chart_image'] }}" style="width: 100%; max-height: 220px;">
                </div>
            @else
                <div style="text-align: center; padding: 20px; border: 1px dashed #ccc; margin: 10px 0; color: #888;">
                    [ Grafik tidak tersedia dalam pratinjau ini ]
                </div>
            @endif

            <table class="main-table">
                <thead>
                    <tr>
                        <th rowspan="2" width="5%">Tgl</th>
                        <th colspan="2">Shift</th>
                        <th rowspan="2" width="5%">Tgl</th>
                        <th colspan="2">Shift</th>
                        <th rowspan="2" width="5%">Tgl</th>
                        <th colspan="2">Shift</th>
                    </tr>
                    <tr>
                        <th width="12%" class="bg-pagi">Pagi</th>
                        <th width="12%" class="bg-sore">Sore</th>
                        <th width="12%" class="bg-pagi">Pagi</th>
                        <th width="12%" class="bg-sore">Sore</th>
                        <th width="12%" class="bg-pagi">Pagi</th>
                        <th width="12%" class="bg-sore">Sore</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 1; $i <= 11; $i++)
                        @php
                            $j = $i + 11;
                            $k = $i + 22;
                            $pagiI = $item['pagi'][$i] ?? '-';
                            $soreI = $item['sore'][$i] ?? '-';
                            $pagiJ = $item['pagi'][$j] ?? '-';
                            $soreJ = $item['sore'][$j] ?? '-';
                            $pagiK = $k <= $daysInMonth ? $item['pagi'][$k] ?? '-' : '-';
                            $soreK = $k <= $daysInMonth ? $item['sore'][$k] ?? '-' : '-';

                            $isErrPI = false;
                            $isErrSI = false;
                            $isErrPJ = false;
                            $isErrSJ = false;
                            $isErrPK = false;
                            $isErrSK = false;

                            $min = $item['standar_min'];
                            $max = $item['standar_max'];

                            if ($pagiI !== '-') {
                                $v = floatval($pagiI);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrPI = true;
                                }
                            }
                            if ($soreI !== '-') {
                                $v = floatval($soreI);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrSI = true;
                                }
                            }
                            if ($pagiJ !== '-') {
                                $v = floatval($pagiJ);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrPJ = true;
                                }
                            }
                            if ($soreJ !== '-') {
                                $v = floatval($soreJ);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrSJ = true;
                                }
                            }
                            if ($pagiK !== '-') {
                                $v = floatval($pagiK);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrPK = true;
                                }
                            }
                            if ($soreK !== '-') {
                                $v = floatval($soreK);
                                if ((!is_null($min) && $v < $min) || (!is_null($max) && $v > $max)) {
                                    $isErrSK = true;
                                }
                            }
                        @endphp
                        <tr>
                            {{-- Column 1-11 --}}
                            <td>{{ $i }}</td>
                            <td class="bg-pagi" style="{{ $isErrPI ? 'color: red; font-weight: bold;' : '' }}">
                                {{ $pagiI }}</td>
                            <td class="bg-sore" style="{{ $isErrSI ? 'color: red; font-weight: bold;' : '' }}">
                                {{ $soreI }}</td>

                            {{-- Column 12-22 --}}
                            <td>{{ $j }}</td>
                            <td class="bg-pagi" style="{{ $isErrPJ ? 'color: red; font-weight: bold;' : '' }}">
                                {{ $pagiJ }}</td>
                            <td class="bg-sore" style="{{ $isErrSJ ? 'color: red; font-weight: bold;' : '' }}">
                                {{ $soreJ }}</td>

                            {{-- Column 23-31 --}}
                            @if ($k <= $daysInMonth)
                                <td>{{ $k }}</td>
                                <td class="bg-pagi" style="{{ $isErrPK ? 'color: red; font-weight: bold;' : '' }}">
                                    {{ $pagiK }}</td>
                                <td class="bg-sore" style="{{ $isErrSK ? 'color: red; font-weight: bold;' : '' }}">
                                    {{ $soreK }}</td>
                            @else
                                <td style="background:#eee;"></td>
                                <td style="background:#eee;"></td>
                                <td style="background:#eee;"></td>
                            @endif
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
        @if (($index + 1) % 2 == 0 && !$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>

</html>
