<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Parking Slot</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; }
        .form-container {
            width: 420px; margin: 50px auto; background: #fff;
            padding: 20px; border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 { text-align: center; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, button {
            width: 100%; padding: 8px; margin-top: 6px;
        }
        button {
            margin-top: 20px; background: #007bff;
            color: #fff; border: none; cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .error { color: red; font-size: 14px; }
        .back-link { display: block; margin-top: 10px; text-align: center; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Add Parking Slot</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('parking-slots.store') }}" method="POST">
        @csrf

        <label for="location">Location (e.g. A1, B3)</label>
        <input type="text" id="location" name="location"
               value="{{ old('location') }}" required>

        <label for="type">Type (optional)</label>
        <input type="text" id="type" name="type"
               value="{{ old('type') }}" placeholder="Regular / VIP / PWD">

        <label for="capacity">Capacity (optional)</label>
        <input type="number" id="capacity" name="capacity"
               value="{{ old('capacity') }}" min="1">

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>

        <button type="submit">Save Slot</button>
    </form>

    <a href="{{ route('parking-slots.index') }}" class="back-link">← Back to Slots</a>
</div>
</body>
</html>
