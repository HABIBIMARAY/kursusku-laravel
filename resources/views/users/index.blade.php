<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7fb;
            color: #0f172a;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            background: #0369a1;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #0284c7;
        }

        .section {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
            overflow-x: auto;
        }

        .section h2 {
            margin-top: 0;
            color: #0369a1;
            font-size: 19px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th,
        td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f1f5f9;
            color: #334155;
        }

        .role {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .admin {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .operator {
            background: #dcfce7;
            color: #15803d;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .back {
            margin-bottom: 20px;
            display: inline-block;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="{{ route('dashboard') }}" class="btn back">
            ← Kembali ke Dashboard
        </a>

        <div class="header">
            <div>
                <h1>Kelola Akun Staf</h1>
                <p class="subtitle">Pengelolaan akun Admin dan Operator KursusKu</p>
            </div>

        </div>

        <div class="section">
            <h2>Daftar Akun Pengguna</h2>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->role === 'admin')
                            <span class="role admin">Admin</span>
                            @else
                            <span class="role operator">Operator</span>
                            @endif
                        </td>
                        <td>
                            {{ $user->status ?? 'Aktif' }}
                        </td>
                        <td>
                            @if ($user->role === 'operator')
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus akun operator ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background:#dc2626">Hapus</button>
                                </form>
                            @else
                                <span style="color:#64748b">Dilindungi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada akun staf.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>