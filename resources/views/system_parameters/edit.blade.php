<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Parameters</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; }
        .container {
            width: 420px; margin: 50px auto; background: #fff;
            padding: 20px; border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 { text-align: center; margin-bottom: 15px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, button {
            width: 100%; padding: 8px; margin-top: 6px;
        }
        button {
            margin-top: 20px; background: #007bff;
            color: #fff; border: none; cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .flash-success {
            background: #d4edda; color: #155724;
            border: 1px solid #c3e6cb;
            padding: 8px 10px; border-radius: 4px;
            margin-bottom: 10px; font-size: 14px;
        }
        .error { color: red; font-size: 14px; margin-top: 8px; }
        ul.error-list { margin: 0; padding-left: 18px; }
        .back-link { display: block; margin-top: 10px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>System Parameters</h2>

    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('system-parameters.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="max_reservation_hours">
            Maximum Reservation Duration (hours)
        </label>
        <input
            type="number"
            id="max_reservation_hours"
            name="max_reservation_hours"
            min="1"
            max="24"
            value="{{ old('max_reservation_hours', $params->max_reservation_hours) }}"
            required
        >

        <label for="max_active_reservations_per_user">
            Maximum Active Reservations Per User
        </label>
        <input
            type="number"
            id="max_active_reservations_per_user"
            name="max_active_reservations_per_user"
            min="1"
            max="10"
            value="{{ old('max_active_reservations_per_user', $params->max_active_reservations_per_user) }}"
            required
        >

        <button type="submit">Save Settings</button>
    </form>

    <a href="{{ route('parking-slots.index') }}" class="back-link">
        ← Back to Parking Slots
    </a>
</div>
</body>
</html>
