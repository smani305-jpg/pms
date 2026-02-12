<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #0b1a30; color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        /* Force pagination info text to be white */
        .page-item.disabled .page-link, .page-link { background-color: #162a47; border-color: #2d4a77; color: white; }
        .page-item.active .page-link { background-color: #ffc107; border-color: #ffc107; color: black; }
        .page-link:hover { background-color: #1e3a63; border-color: #4da3ff; color: white; }
        /* Specifically target the "Showing 1 to X of Y results" text which is usually text-muted */
        div.d-none.d-md-block p.small.text-muted { color: white !important; }
        /* Also general small text in pagination nav */
        nav[role="navigation"] p.small.text-muted { color: white !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 position-relative">
        <div class="container-fluid">
            <!-- user name -->
            <div class="bg-success text-white px-3 py-2 rounded fw-bold">
                Welcome, {{ Auth::user()->name ?? 'User' }}
            </div>
            <!-- my logo -->
            <div class="position-absolute top-50 start-50 translate-middle">
                <div class="d-flex align-items-center gap-1">
                    <span class="text-uppercase fw-bold" style="font-size: 2.2rem; letter-spacing: -1px; font-weight: 800;">
                        Park<span style="color: #4da3ff;">ify</span>
                    </span>
                    <div class="rounded-circle mt-3" style="width: 8px; height: 8px; background-color: #4da3ff;"></div>
                </div>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-success d-flex justify-content-between align-items-center shadow-sm">
                    <h5 class="mb-0"><strong>Total Collection</strong></h5>
                    <span class="fs-4">₹ {{ number_format($total_fee ?? 0, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('report.filter') }}" method="GET">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Vehicle Number</label>
                            <input type="text" name="vehicle_number" class="form-control" placeholder="ABC-1234" value="{{ request('vehicle_number') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Slot No.</label>
                            <input type="text" name="slot_number" class="form-control" placeholder="B-001" value="{{ request('slot_number') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Type</label>
                            <select name="vehicle_type" class="form-select">
                                <option value="">All</option>
                                <option value="bike" {{ request('vehicle_type') == 'bike' ? 'selected' : '' }}>Bike</option>
                                <option value="car" {{ request('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="truck" {{ request('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="in" {{ request('status') == 'in' ? 'selected' : '' }}>Parked</option>
                                <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>Exited</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning text-dark fw-bold me-2">Filter</button>
                            <a href="{{ route('report.index') }}" class="btn btn-primary text-white fw-bold">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Slot</th>
                            <th>Type</th>
                            <th>Number</th>
                            <th>Entry</th>
                            <th>Exit</th>
                            <th>Duration</th>
                            <th>Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        @isset($reports)
                            @foreach($reports as $report)
                            <tr>
                                <td>{{ $report->id }}</td>
                                <td><span class="badge bg-secondary">{{ $report->slot_number }}</span></td>
                                <td>{{ ucfirst($report->vehicle_type) }}</td>
                                <td>{{ $report->vehicle_number }}</td>
                                <td>{{ $report->entry_time }}</td>
                                <td>{{ $report->exit_time ?? 'Parked' }}</td>
                                <td>{{ $report->total_hours ? $report->total_hours . ' hrs' : '-' }}</td>
                                <td>{{ $report->fee ? '₹ ' . $report->fee : '-' }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr><td colspan="7" class="text-center">No records found</td></tr>
                        @endisset
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Pagination and Back Button -->
        <div class="row align-items-center mt-4 pb-5">
            <div class="col-md-6">
                @isset($reports)
                {{ $reports->appends(request()->query())->links('pagination::bootstrap-5') }}
                @endisset
            </div>
            <div class="col-md-6 text-end">
                @auth
                    <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('employee.dashboard') }}" class="btn btn-outline-info px-4">
                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>