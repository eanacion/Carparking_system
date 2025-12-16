<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Parking Slots</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; }
        .container {
            width: 900px; margin: 40px auto; background: #fff;
            padding: 20px 25px; border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 { margin-bottom: 15px; }
        .top-actions {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 15px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td {
            padding: 8px 10px; border-bottom: 1px solid #e0e0e0;
            font-size: 14px; text-align: left;
        }
        th { background: #f1f3f5; }
        a.btn, button.btn {
            display: inline-block; padding: 6px 10px;
            background: #007bff; color: #fff; text-decoration: none;
            border-radius: 4px; border: none; cursor: pointer;
            font-size: 13px;
        }
        a.btn:hover, button.btn:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #565e64; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #b02a37; }
        .flash-success, .flash-error {
            padding: 8px 10px; border-radius: 4px; margin-bottom: 10px;
            font-size: 14px;
        }
        .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .empty { font-style: italic; color: #666; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-actions">
        <h2>Parking Slots</h2>

        <div>
            {{-- OPTIONAL: link to the user's reservation list --}}
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary" style="margin-right: 6px;">
                My Reservations
            </a>

            <a href="{{ route('parking-slots.create') }}" class="btn">+ Add Slot</a>
        </div>
    </div>

    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash-error">{{ session('error') }}</div>
    @endif

    @if($slots->isEmpty())
        <p class="empty">No parking slots configured yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Active Reservations</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($slots as $slot)
                <tr>
                    <td>{{ $slot->id }}</td>
                    <td>{{ $slot->location }}</td>
                    <td>{{ $slot->type ?? '-' }}</td>
                    <td>{{ $slot->capacity ?? '-' }}</td>
                    <td>{{ ucfirst($slot->status) }}</td>
                    <td>{{ $slot->active_reservations_count }}</td>
                    <td>
                        {{-- View reservation history for this slot --}}
                        <a href="{{ route('parking-slots.reservations', $slot->id) }}" class="btn btn-secondary">
                            View Reservations
                        </a>

                        {{-- Edit slot --}}
                        <a href="{{ route('parking-slots.edit', $slot->id) }}" class="btn" style="margin-left:4px;">
                            Edit
                        </a>

                        {{-- Delete slot (only works if no active reservations) --}}
                        <form action="{{ route('parking-slots.destroy', $slot->id) }}"
                              method="POST"
                              style="display:inline-block; margin-left:4px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Delete this slot? This is only allowed if there are no active reservations.')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
