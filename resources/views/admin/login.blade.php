<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(0, 20, 50, .55), rgba(0, 20, 50, .55)),
                url('/images/bg-admin.jpg') center/cover no-repeat;
        }

        .login-card {
            background: white;
            width: 540px;
            max-width: 90%;
            padding: 35px;
            border-radius: 9px;
            box-shadow: 0 5px 25px rgba(0,0,0,.2);
        }

        h1 {
            text-align: center;
            color: #1670e9;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 17px;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 22px;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #1670e9;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background: #0959c7;
        }

        .info {
            text-align: center;
            color: #666;
            margin-top: 25px;
            line-height: 1.8;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h1>Login Admin</h1>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <label>Email Address</label>
            <input type="email"
                   name="email"
                   placeholder="name@example.com"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button type="submit">Login</button>
        </form>

        <div class="info">
            Email : admin@example.com<br>
            Password : admin<br>
            Rekayasa Web | SI UNPAM
        </div>

    </div>

</body>
</html>
