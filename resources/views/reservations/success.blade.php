<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Successful</title>

    <style>
        body {
            background-color: #eef2f3;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 450px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 12px rgba(0,0,0,0.05);
        }

        h2 {
            color: #28a745;
        }

        .info-box {
            text-align: left;
            margin-top: 15px;
            font-size: 16px;
        }

        .info-box p {
            margin: 8px 0;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Reservation Successful!</h2>
    <p>Your reservation has been recorded by the system.</p>

    <div class="info-box">
        @if(session('reservation_id'))
            <p><strong>Reservation ID:</strong> {{ session('reservation_id') }}</p>
        @endif

        @if(session('name'))
            <p><strong>Name:</strong> {{ session('name') }}</p>
        @endif

        @if(session('email'))
            <p><strong>Email:</strong> {{ session('email') }}</p>
        @endif

        @if(session('slot'))
            <p><strong>Slot:</strong> {{ session('slot') }}</p>
        @endif

        @if(session('date'))
            <p><strong>Date:</strong> {{ session('date') }}</p>
        @endif

        @if(session('start') && session('end'))
            <p><strong>Time:</strong> {{ session('start') }} – {{ session('end') }}</p>
        @endif

        @if(session('status'))
            <p><strong>Status:</strong> {{ session('status') }}</p>
        @endif

    <div style="margin-top: 20px;">
    <a href="{{ route('reservations.create') }}" style="margin-right: 10px;">
        Make Another Reservation
    </a>
    <a href="{{ route('home') }}">Back to Home</a>
</div>  


</body>
</html>
