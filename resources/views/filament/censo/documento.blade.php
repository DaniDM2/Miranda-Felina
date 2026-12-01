<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $informe->titulo }}</title>
    <style>
        @page {
            margin: 24px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #000;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <h1>{{ $informe->titulo }}</h1>
    @include('filament.censo.tabla', ['informe' => $informe])
</body>
</html>
