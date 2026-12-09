<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f4f7fb;
            color: #0f172a;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #0369a1;
        }

        label {
            display: block;
            margin-top: 17px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0369a1;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
        }

        .success {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 7px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Pendaftaran KursusKu</h2>
        <p>Silakan isi formulir untuk mendaftar kursus.</p>

        @if (session('success'))
        <div class="success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('visitor.register.store') }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf

            <label>Pilih Kursus</label>
            <select name="course_id" required>
                <option value="">-- Pilih Kursus --</option>
                @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                    {{ $course->name }}
                </option>
                @endforeach
            </select>

            <label>Nama Lengkap</label>
            <input type="text" name="name"
                value="{{ old('name') }}" required>

            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}" required>

            <label>Nomor Telepon</label>
            <input type="text" name="phone"
                value="{{ old('phone') }}">

            <label>Foto Peserta</label>
            <input type="file" name="photo"
                accept=".jpg,.jpeg,.png,.webp" required>

            <button type="submit">Daftar Sekarang</button>
        </form>
    </div>

</body>

</html>