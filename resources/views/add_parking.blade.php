<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle - Parkify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #0b1a30; 
            color: #ffffff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background-color: #ffffff;
            border-radius: 12px;
            color: #333;
        }
        .card-header {
            letter-spacing: 2px;
            font-weight: 700;
        }
        label {
            font-weight: 600;
            color: #495057;
        }
    </style>
</head>
<body>
    @include('layouts.employee_header')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0"><i class="fas fa-parking me-2"></i>PARKIFY</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        {{-- Laravel Success/Error Messages --}}
                        @if(session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form points to a Laravel Route --}}
                       <form action="{{ route('add_parking_record') }}" method="POST">
                         @csrf
                        
                        <!-- Selected Slot (Read Only) -->
                        <div class="mb-3">
                            <label class="form-label text-white">Selected Slot</label>
                            <input type="text" name="slot_number" class="form-control" value="{{ $selected_slot ?? '' }}" readonly style="background-color: #e9ecef; color: #333; font-weight: bold;">
                        </div>

                        <!-- Vehicle Type (Read Only) -->
                        <div class="mb-3">
                            <label class="form-label text-white">Vehicle Type</label>
                            <input type="text" name="vehicle_type" class="form-control" value="{{ $selected_type ?? '' }}" readonly style="background-color: #e9ecef; color: #333; text-transform: capitalize;">
                        </div>

                        <!-- Vehicle Number (Manual Input) -->
                        <div class="mb-4">
                            <label for="vehicle_number" class="form-label text-white">Vehicle Number</label>
                            <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" placeholder="Enter License Plate (e.g. ABC-123)" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">Submit Entry</button>
                            <a href="{{ route('select_slot') }}" class="btn btn-warning">Choose Different Slot</a>
                        </div>
                    </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-info">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>