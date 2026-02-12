<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Parking Slot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #0b1a30; color: white;     font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
        .slot-card {
            width: 100px;
            height: 80px;
            margin: 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            text-decoration: none;
            transition: transform 0.2s;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        .slot-card:hover { transform: scale(1.05); color: white; }
        .slot-available { background-color: #198754; border: 2px solid #146c43; } /* Green */
        .slot-occupied { background-color: #dc3545; border: 2px solid #b02a37; cursor: not-allowed; opacity: 0.7; } /* Red */
        
        .section-title {
            border-bottom: 2px solid #3366cc;
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
            color: #66b0ff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    @include('layouts.employee_header')

    <div class="container pb-5">
        <h2 class="text-center mb-4 text-white">Select a Parking Slot</h2>
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Tabs as Links for Vehicle Types -->
        <ul class="nav nav-pills nav-fill mb-4">
            <li class="nav-item">
                <a class="nav-link {{ $type == 'bike' ? 'active bg-warning text-dark' : 'bg-light text-dark border' }}" href="{{ route('select_slot', ['type' => 'bike']) }}">
                    <i class="fas fa-motorcycle me-2"></i>Bike
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $type == 'car' ? 'active bg-warning text-dark' : 'bg-light text-dark border' }}" href="{{ route('select_slot', ['type' => 'car']) }}">
                    <i class="fas fa-car me-2"></i>Car
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $type == 'truck' ? 'active bg-warning text-dark' : 'bg-light text-dark border' }}" href="{{ route('select_slot', ['type' => 'truck']) }}">
                    <i class="fas fa-truck me-2"></i>Truck
                </a>
            </li>
        </ul>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-end mb-3">
            {{ $slots->appends(['type' => $type])->links('pagination::bootstrap-5') }}
        </div>

        <!-- Grid for Selected Type -->
        <div class="d-flex flex-wrap justify-content-center mb-4">
            @forelse($slots as $slot)
                @if($slot->is_occupied)
                    <div class="slot-card slot-occupied" title="Occupied">
                        {{ $slot->slot_number }}
                    </div>
                @else
                    <a href="{{ route('add_parking', ['slot' => $slot->slot_number, 'type' => $type]) }}" class="slot-card slot-available">
                        {{ $slot->slot_number }}
                    </a>
                @endif
            @empty
                <p class="text-center text-muted">No slots found for {{ ucfirst($type) }}.</p>
            @endforelse
        </div>


        
        <div class="mt-5 text-center">
             <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-info px-4">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .nav-pills .nav-link { margin: 0 5px; border-radius: 5px; font-weight: bold; }
        .nav-pills .nav-link.active { box-shadow: 0 0 10px rgba(255,255,255,0.3); transform: scale(1.05); }
    </style>
</body>
</html>
