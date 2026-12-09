<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Pendaftaran - KursusKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
            color: #0f172a;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #0369a1;
        }

        .data {
            padding: 12px;
            margin: 10px 0;
            background: #f1f5f9;
            border-radius: 7px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #0369a1;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Preview Pendaftaran Kursus</h2>
        <p>Periksa kembali data pendaftaran Anda.</p>

        <div class="data">
            <strong>Nama:</strong> {{ $data['nama'] }}
        </div>

        <div class="data">
            <strong>Email:</strong> {{ $data['email'] }}
        </div>

        <div class="data">
            <strong>Kursus:</strong> {{ $data['kursus'] }}
        </div>

        <a href="{{ route('pendaftaran') }}">Kembali ke Pendaftaran</a>
    </div>

</body>

</html>