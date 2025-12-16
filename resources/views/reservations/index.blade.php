<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Reservations</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .container {
            width: 900px;
            margin: 40px auto;
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        h2 {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .section {
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #e0e0e0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f1f3f5;
        }

        .status {
            font-weight: bold;
        }

        .status.confirmed { color: #28a745; }
        .status.pending   { color: #ff9800; }
        .status.cancelled { color: #d32f2f; }

        .top-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .nav-left a,
        .nav-right a {
            font-size: 13px;
            margin-right: 8px;
            text-decoration: none;
            color: #007bff;
        }

        .nav-left a:hover,
        .nav-right a:hover {
            text-decoration: underline;
        }

        a.btn, button.btn {
            display: inline-block;
            padding: 6px 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        a.btn:hover, button.btn:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #b02a37;
        }

        .empty {
            font-style: italic;
            color: #666;
            margin-top: 5px;
        }

        .flash-success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .flash-error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    {{-- Top navigation --}}
    <div class="top-links">
        <div class="nav-left">
            <a href="{{ route('home') }}">&larr; Home</a>
        </div>

        <h2>My Reservations</h2>

        <div class="nav-right">
            <a href="{{ route('admin.dashboard') }}">Admin Area</a>
            <a href="{{ route('reservations.create') }}" class="btn">
                + Create New Reservation
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flash-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flash-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- ========================= --}}
    {{-- UPCOMING RESERVATIONS --}}
    {{-- ========================= --}}
    <div class="section">
        <h3>Upcoming Reservations</h3>

        @if($upcomingReservations->isEmpty())
            <p class="empty">You have no upcoming reservations.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Slot</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($upcomingReservations as $reservation)
                    <tr>
                        <td>{{ $reservation->parkingSlot?->location ?? 'N/A' }}</td>
                        <td>{{ $reservation->reservation_date }}</td>
                        <td>{{ $reservation->start_time }}</td>
                        <td>{{ $reservation->end_time }}</td>
                        <td class="status {{ $reservation->status }}">
                            {{ ucfirst($reservation->status) }}
                        </td>
                        <td>{{ $reservation->notes ?? '-' }}</td>
                        <td>
                            @if($reservation->status !== 'cancelled')
                                {{-- Edit reservation --}}
                                <a href="{{ route('reservations.edit', $reservation->id) }}" class="btn">
                                    Edit
                                </a>

                                {{-- Cancel reservation – uses DELETE method to match route --}}
                                <form action="{{ route('reservations.cancel', $reservation->id) }}"
                                      method="POST"
                                      style="display:inline-block; margin-left:4px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                        Cancel
                                    </button>
                                </form>
                            @else
                                <span class="empty">No actions available</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- ========================= --}}
    {{-- PAST RESERVATIONS --}}
    {{-- ========================= --}}
    <div class="section">
        <h3>Past Reservations</h3>

        @if($pastReservations->isEmpty())
            <p class="empty">You have no past reservations.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Slot</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($pastReservations as $reservation)
                    <tr>
                        <td>{{ $reservation->parkingSlot?->location ?? 'N/A' }}</td>
                        <td>{{ $reservation->reservation_date }}</td>
                        <td>{{ $reservation->start_time }}</td>
                        <td>{{ $reservation->end_time }}</td>
                        <td class="status {{ $reservation->status }}">
                            {{ ucfirst($reservation->status) }}
                        </td>
                        <td>{{ $reservation->notes ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

</body>
</html>
