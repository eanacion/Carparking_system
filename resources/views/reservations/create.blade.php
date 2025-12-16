<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parking Slot Reservation</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .form-container {
            width: 420px;
            margin: 50px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.01);
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input, select, textarea, button {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
        }

        button {
            margin-top: 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div style="margin-bottom: 10px;">
    <a href="{{ route('home') }}" style="margin-right: 10px;">&larr; Back to Home</a>
    <a href="{{ route('reservations.index') }}">My Reservations</a>
</div>
    <h2>Reserve a Parking Slot</h2>
    {{-- Display validation errors --}}
    @if ($errors->any())    
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf

        {{-- Full Name --}}
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>

        {{-- Email --}}
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>

        {{-- Parking Slot --}}
        <label for="parking_slot_id">Select Parking Slot</label>
        <select name="parking_slot_id" id="parking_slot_id" required>
            <option value="">-- Choose a Slot --</option>

            @foreach ($slots as $slot)
                <option value="{{ $slot->id }}"
                    {{ old('parking_slot_id') == $slot->id ? 'selected' : '' }}>
                    {{ $slot->location }} — {{ $slot->status }}
                </option>
            @endforeach
        </select>

        {{-- Reservation Date --}}
        <label for="reservation_date">Reservation Date</label>
        <input type="date" name="reservation_date" id="reservation_date"
               value="{{ old('reservation_date') }}" required>

        {{-- Start Time --}}
        <label for="start_time">Start Time</label>
        <input type="time" name="start_time" id="start_time"
               value="{{ old('start_time') }}" required>

        {{-- End Time --}}
        <label for="end_time">End Time</label>
        <input type="time" name="end_time" id="end_time"
               value="{{ old('end_time') }}" required>

        {{-- Notes --}}
        <label for="notes">Notes (Optional)</label>
        <textarea name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>

        <button type="submit">Submit Reservation</button>
    </form>
</div>

</body>
</html>
