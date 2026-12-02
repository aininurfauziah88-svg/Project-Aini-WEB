<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        header {
            background: #1670e9;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        .content {
            padding: 35px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        .logout {
            background: white;
            color: #1670e9;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <header>
        <h2>Admin Panel</h2>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </header>

    <div class="content">

        <div class="card">
            <h1>Selamat Datang, Admin!</h1>

            <p>
                Kamu berhasil masuk ke Dashboard Admin.
            </p>

            <p>
                Email: {{ session('admin_email') }}
            </p>
        </div>

    </div>

</body>
</html>
