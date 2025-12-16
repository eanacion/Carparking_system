<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parking Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .container {
            width: 380px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 {
            margin-top: 0;
            margin-bottom: 15px;
            text-align: center;
        }
        label {
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 12px;
        }
        button.btn {
            width: 100%;
            padding: 8px 10px;
            border: none;
            border-radius: 4px;
            background: #007bff;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }
        button.btn:hover {
            background: #0056b3;
        }
        .flash-error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .flash-success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .top-link {
            margin-bottom: 10px;
            font-size: 13px;
        }
        .top-link a {
            color: #6c2dbf;
            text-decoration: none;
        }
        .top-link a:hover {
            text-decoration: underline;
        }
        .field-error {
            color: #d32f2f;
            font-size: 12px;
            margin-top: -6px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top-link">
        ← <a href="{{ route('home') }}">Back to Home</a>
    </div>

    <h2>Parking Administrator Login</h2>

    {{-- Global error from controller (e.g. wrong credentials) --}}
    @if(session('error'))
        <div class="flash-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="flash-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div>
            <label for="email">Admin Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <button type="submit" class="btn">
            Login as Admin
        </button>
    </form>

</div>

</body>
</html>
