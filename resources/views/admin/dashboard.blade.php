<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Parking System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
        }
        .logout-wrapper {
            text-align: right;
            margin-bottom: 10px;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        p.subtitle {
            margin-top: 0;
            color: #666;
            font-size: 14px;
        }
        .cards {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 25px;
        }
        .card {
            flex: 1;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px 18px 25px;
            transition: box-shadow 0.2s ease, transform 0.2s ease, background 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transform: translateY(-2px);
            background: #ffffff;
        }
        .card h2 {
            margin-top: 0;
        }
        .card p {
            font-size: 14px;
            color: #555;
            min-height: 40px;
        }
        a.btn,
        button.btn {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 10px;
            background: #007bff;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        a.btn:hover,
        button.btn:hover {
            background: #0056b3;
        }
        .btn-logout {
            background: #dc3545;
        }
        .btn-logout:hover {
            background: #b02a37;
        }
        .back-link {
            margin-top: 25px;
            font-size: 13px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 700px) {
            .cards {
                flex-direction: column;
            }
            .logout-wrapper {
                text-align: center;
            }
        }
    </style>
</head>
<body>
<div class="container">

    {{-- Logout button --}}
    <div class="logout-wrapper">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    <h1>Parking Administrator</h1>
    <p class="subtitle">Choose what you want to manage.</p>

    <div class="cards">
        {{-- MANAGE SYSTEM (PARKING SLOTS) --}}
        <div class="card">
            <h2>Manage Parking Slots</h2>
            <p>
                Add, edit, or remove parking slots and check active reservations per slot.
            </p>
            <a href="{{ route('parking-slots.index') }}" class="btn">
                Go to Parking Slots
            </a>
        </div>

        {{-- SYSTEM PARAMETERS --}}
        <div class="card">
            <h2>System Parameters</h2>
            <p>
                Configure global rules like reservation duration and maximum active reservations per user.
            </p>
            <a href="{{ route('system-parameters.edit') }}" class="btn">
                Go to System Parameters
            </a>
        </div>
    </div>

    <div class="back-link">
        <a href="{{ route('home') }}">&#8592; Back to Welcome Page</a>
    </div>
</div>
</body>
</html>
