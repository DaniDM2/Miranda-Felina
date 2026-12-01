@php
    use App\Support\InformeCensoPaleta as Color;
@endphp

<div class="censo-informe">
    <style>
        .censo-informe {
            background: #{{ Color::FONDO }};
            color: #{{ Color::TEXTO }};
            padding: 12px;
            overflow-x: auto;
            width: max-content;
            max-width: 100%;
        }

        .censo-tabla,
        .censo-desglose {
            border-collapse: collapse;
            margin: 0 0 16px;
        }

        .censo-tabla th,
        .censo-tabla td,
        .censo-desglose th,
        .censo-desglose td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: center;
            font-size: 12px;
            line-height: 1.2;
        }

        .censo-tabla th {
            font-weight: 700;
        }

        .censo-machos {
            background: #{{ Color::MACHOS }};
            color: #{{ Color::TEXTO_CLARO }};
        }

        .censo-esterilizados {
            background: #{{ Color::ESTERILIZADOS }};
            color: #{{ Color::TEXTO_CLARO }};
        }

        .censo-enteros {
            background: #{{ Color::ENTEROS }};
            color: #{{ Color::TEXTO_CLARO }};
        }

        .censo-hembras {
            background: #{{ Color::HEMBRAS }};
            color: #{{ Color::TEXTO_CLARO }};
        }

        .censo-hembras-suave {
            background: #{{ Color::HEMBRAS_SUAVE }};
            color: #{{ Color::TEXTO }};
        }

        .censo-desconocidos {
            background: #{{ Color::DESCONOCIDOS }};
            color: #{{ Color::TEXTO_CLARO }};
        }

        .censo-desconocidos-suave {
            background: #{{ Color::DESCONOCIDOS_SUAVE }};
            color: #{{ Color::TEXTO }};
        }

        .censo-total {
            background: #{{ Color::TOTAL }};
            color: #{{ Color::TEXTO }};
            font-weight: 700;
        }

        .censo-porcentaje {
            background: #{{ Color::PORCENTAJE }};
            color: #{{ Color::TEXTO }};
        }

        .censo-vacia,
        .censo-cifra,
        .censo-gran-total {
            background: #{{ Color::FONDO }};
            color: #{{ Color::TEXTO }};
        }

        .censo-gran-total {
            font-size: 16px;
            font-weight: 700;
            min-width: 4.5rem;
        }

        .censo-etiqueta {
            min-width: 9.5rem;
        }

        .censo-desglose caption {
            caption-side: top;
            margin: 0 0 6px;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            color: #{{ Color::TEXTO }};
        }

        .censo-desglose th {
            background: #{{ Color::DESCONOCIDOS_SUAVE }};
            font-weight: 700;
            text-align: left;
        }

        .censo-desglose td {
            min-width: 4rem;
            background: #{{ Color::FONDO }};
        }
    </style>

    <table class="censo-tabla">
        <tr>
            <th class="censo-vacia" rowspan="3"></th>
            <th class="censo-machos" colspan="2">Machos</th>
            <th class="censo-hembras" colspan="2">Hembras</th>
            <th class="censo-desconocidos" rowspan="2">Desconocidos</th>
        </tr>
        <tr>
            <th class="censo-esterilizados censo-etiqueta">Machos esterilizados</th>
            <th class="censo-enteros">M. Enteros</th>
            <th class="censo-hembras censo-etiqueta">Hembras esterilizadas</th>
            <th class="censo-hembras-suave">H. Enteras</th>
        </tr>
        <tr>
            <td class="censo-cifra">{{ $informe->machosEsterilizados }}</td>
            <td class="censo-cifra">{{ $informe->machosEnteros }}</td>
            <td class="censo-cifra">{{ $informe->hembrasEsterilizadas }}</td>
            <td class="censo-cifra">{{ $informe->hembrasEnteras }}</td>
            <td class="censo-desconocidos-suave"></td>
        </tr>
        <tr>
            <th class="censo-total">Total</th>
            <td class="censo-cifra" colspan="2">{{ $informe->totalMachos() }}</td>
            <td class="censo-cifra" colspan="2">{{ $informe->totalHembras() }}</td>
            <td class="censo-desconocidos-suave">{{ $informe->desconocidos() }}</td>
        </tr>
        <tr>
            <th class="censo-vacia"></th>
            <th class="censo-esterilizados">Machos esterilizados</th>
            <th class="censo-enteros">M. Enteros</th>
            <th class="censo-hembras">Hembras esterilizadas</th>
            <th class="censo-hembras-suave">H. Enteras</th>
            <td class="censo-desconocidos-suave"></td>
        </tr>
        <tr>
            <th class="censo-vacia"></th>
            <td class="censo-porcentaje">{{ $informe->porcentajeMachosEsterilizados() }}</td>
            <td class="censo-porcentaje">{{ $informe->porcentajeMachosEnteros() }}</td>
            <td class="censo-porcentaje">{{ $informe->porcentajeHembrasEsterilizadas() }}</td>
            <td class="censo-porcentaje">{{ $informe->porcentajeHembrasEnteras() }}</td>
            <td class="censo-desconocidos-suave"></td>
        </tr>
    </table>

    <table class="censo-tabla">
        <tr>
            <th class="censo-vacia"></th>
            <th class="censo-esterilizados" colspan="2">TOTAL M y H esterilizados</th>
            <th class="censo-enteros" colspan="2">TOTAL M y H animales enteros</th>
        </tr>
        <tr>
            <th class="censo-total">Total</th>
            <td class="censo-cifra">{{ $informe->totalEsterilizados() }}</td>
            <td class="censo-porcentaje">{{ $informe->porcentajeEsterilizados() }}</td>
            <td class="censo-cifra">{{ $informe->totalEnteros() }}</td>
            <td class="censo-porcentaje">{{ $informe->porcentajeEnteros() }}</td>
        </tr>
        <tr>
            <td class="censo-gran-total">{{ $informe->granTotal() }}</td>
        </tr>
    </table>

    <table class="censo-desglose">
        <caption>Desglose de desconocidos</caption>
        <tr>
            <th>Itinerantes</th>
            <td>{{ $informe->itinerantes }}</td>
        </tr>
        <tr>
            <th>Sexo desconocido</th>
            <td>{{ $informe->sexoDesconocido }}</td>
        </tr>
        <tr>
            <th>Cachorros</th>
            <td>{{ $informe->cachorros }}</td>
        </tr>
    </table>
</div>
