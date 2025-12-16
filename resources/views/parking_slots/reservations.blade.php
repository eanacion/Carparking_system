<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation History - {{ $parkingSlot->location ?? $parkingSlot->name ?? 'Parking Slot' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background: #ffffff;
            padding: 20px 25px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        h1 {
            margin-top: 0;
            text-align: center;
        }
        .slot-info {
            text-align: center;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #f0f2f5;
        }
        tr:nth-child(even) {
            background: #fafafa;
        }
        .status-badge {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .status-pending   { background: #fff3cd; color: #856404; }

        .no-data {
            text-align: center;
            padding: 20px 0;
            color: #666;
        }
        .top-links {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .top-links a {
            text-decoration: none;
            color: #007bff;
        }
        .top-links a:hover {
            text-decoration: underline;
        }
        .back-button {
            margin-top: 15px;
            text-align: center;
        }
        .back-button a {
            display: inline-block;
            padding: 8px 14px;
            background: #007bff;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        .back-button a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-links">
        <a href="{{ route('parking-slots.index') }}">&larr; Back to Parking Slots</a>
        <a href="{{ route('reservations.index') }}">View My Reservations</a>
    </div>

    <h1>Reservation History</h1>

    <div class="slot-info">
        <strong>Slot:</strong>
        {{ $parkingSlot->location ?? $parkingSlot->name ?? $parkingSlot->id }}
    </div>

    @if ($reservations->isEmpty())
        <div class="no-data">
            No reservations found for this slot yet.
        </div>
    @else
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Date</th>
                <th>Time Range</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Created At</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($reservations as $index => $reservation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        {{ optional($reservation->user)->name ?? 'User ID: '.$reservation->user_id }}
                    </td>
                    <td>{{ $reservation->reservation_date }}</td>
                    <td>{{ $reservation->start_time }} – {{ $reservation->end_time }}</td>
                    <td>
                        @php
                            $statusClass = match($reservation->status) {
                                'confirmed' => 'status-confirmed',
                                'cancelled' => 'status-cancelled',
                                'pending'   => 'status-pending',
                                default     => '',
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {{ $reservation->status }}
                        </span>
                    </td>
                    <td>{{ $reservation->notes ?? '—' }}</td>
                    <td>{{ $reservation->created_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <div class="back-button">
        <a href="{{ route('parking-slots.index') }}">Back to Parking Slot List</a>
    </div>
</div>
</body>
</html>
