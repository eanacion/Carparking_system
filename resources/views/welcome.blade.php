<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parking Slot Reservation System</title>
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
        h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        p.subtitle {
            margin-top: 0;
            color: #666;
            font-size: 14px;
        }
        .role-cards {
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
            box-shadow: 0 0 0 rgba(0,0,0,0);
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
        a.btn {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 10px;
            background: #007bff;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        a.btn:hover {
            background: #0056b3;
        }
        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #888;
        }
        @media (max-width: 700px) {
            .role-cards {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Parkhub Parking Reservation System</h1>
    <p class="subtitle">Please select how you want to use the system.</p>

    <div class="role-cards">        
        {{-- USER / DRIVER CARD --}}
        <div class="card">
            <h2>User / Driver</h2>
            <p>
                Reserve an available parking slot by choosing a date and time.
            </p>
            <a href="{{ route('reservations.create') }}" class="btn">
                Go to Reservation Form
            </a>
        </div>

        {{-- PARKING ADMINISTRATOR CARD --}}
        <div class="card">
            <h2>Parking Administrator</h2>
            <p>
                Manage parking slots and configure system parameters.
            </p>
            <a href="{{ route('admin.dashboard') }}" class="btn">
                Go to Admin Area
            </a>
        </div>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Parkhub Parking Slot Reservation System
    </div>
</div>
</body>
</html>
