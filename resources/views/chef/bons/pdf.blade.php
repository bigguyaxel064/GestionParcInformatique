<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bon de Validation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .header {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <p>Bon de Livraison - Code: {{ $filePath }}</p>
        <p>Date et Heure: {{ $date }}</p>
        <img src="{{ asset('public/assets/images/logo-icon.png') }}" alt="">
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Type de Bien</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($type_biens as $type_bien)
                <tr>
                    <td>{{ $type_bien->nom }}</td>
                    <td>{{ $type_bien->nombre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
