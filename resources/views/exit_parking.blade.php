<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Reports - Parkify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #0b1a30; color: #ffffff; font-family: 'Segoe UI', sans-serif; }
        .card { background-color: #ffffff; color: #333; border: none; border-radius: 12px; }
        .table thead { background-color: #162a47; color: white; }
        .search-header { background-color: #162a47; border-bottom: 3px solid #0d6efd; }
        .badge-bike { background-color: #e3f2fd; color: #0d47a1; }
        .badge-car { background-color: #f3e5f5; color: #4a148c; }
    </style>
</head>
<body>
@include('layouts.employee_header')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-sign-out-alt me-2"></i>EXIT VEHICLE</h4>
                </div>
                <div class="card-body p-4">
                    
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

                    <!-- Search Form -->
                    <form action="{{ route('search_vehicle') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold">Vehicle Number</label>
                            <div class="input-group">
                                <input type="text" name="vehicle_number" class="form-control form-control-lg" placeholder="Enter Vehicle Number" value="{{ $parking->vehicle_number ?? old('vehicle_number') }}" required>
                                <button type="submit" class="btn btn-primary fw-bold">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Preview Section -->
                    @if(isset($parking))
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark border-bottom pb-2 mb-3">Exit Preview</h5>
                                <div class="row g-3 text-dark">
                                    <div class="col-12 text-center border-bottom pb-2">
                                        <small class="text-muted d-block">Parked Slot</small>
                                        <h3 class="fw-bold text-primary">{{ $parking->slot_number }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Entry Time</small>
                                        <p class="fw-bold">{{ $parking->entry_time }}</p>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Duration</small>
                                        <p class="fw-bold">{{ $total_hours }} Hours</p>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 bg-white rounded border text-center">
                                            <small class="text-muted d-block">Calculated Fee</small>
                                            <h2 class="text-success fw-bold mb-0">₹ {{ number_format($fee, 2) }}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Form -->
                        <form action="{{ route('exit_parking_record') }}" method="POST">
                            @csrf
                            <input type="hidden" name="vehicle_number" value="{{ $parking->vehicle_number }}">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning btn-lg fw-bold">
                                    <i class="fas fa-check-circle me-2"></i>Confirm & Exit
                                </button>
                            </div>
                        </form>
                    @endif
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