<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Parkify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { 
            /* Added !important to ensure it overrides any other Bootstrap defaults */
            background-color: #0b1a30 !important; 
            color: #ffffff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        /* Optional: Make the card look better against the dark background */
        .card {
            background-color: #162a47;
            color: white;
            border: 1px solid #2d4a77;
        }
        .table {
            color: white;
        }
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            color: white;
            --bs-table-accent-bg: rgba(255, 255, 255, 0.05);
        }
        /* Force pagination info text to be white */
        .page-item.disabled .page-link, .page-link { background-color: #162a47; border-color: #2d4a77; color: white; }
        .page-item.active .page-link { background-color: #ffc107; border-color: #ffc107; color: black; }
        .page-link:hover { background-color: #1e3a63; border-color: #4da3ff; color: white; }
        div.d-none.d-md-block p.small.text-muted { color: white !important; }
        nav[role="navigation"] p.small.text-muted { color: white !important; }
    </style>
</head>
<body>
    @include('layouts.employee_header')

    <div class="container">
        <div class="row">
            <div class="col-lg-10 mt-4 mx-auto">
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Parking Records</h5>
                        <span class="badge bg-white text-success">Active Logs</span>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Slot</th>
                                        <th>Type</th>
                                        <th>Number</th>
                                        <th>Entry Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($parkings as $parking)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                         <td>{{ $parking->slot_number }} </td>
                                        <td>{{ ucfirst($parking->vehicle_type) }}</td>
                                        <td>{{ $parking->vehicle_number }}</td>
                                        <td>{{ $parking->entry_time }}</td>
                                        <td>
                                            <a href="{{ route('exit_parking', ['vehicle_number' => $parking->vehicle_number]) }}" class="btn btn-sm btn-warning fw-bold">Exit Process</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No vehicles currently parked.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        {{ $parkings->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                <div class="text-center mb-5">
                    <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-info px-4">
                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>