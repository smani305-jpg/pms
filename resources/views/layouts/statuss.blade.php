
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body { background-color: #0b1a30; color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header-box { background-color: #0056b3; text-align: center; padding: 12px; font-weight: bold; font-size: 1.4rem; margin-bottom: 15px; border-radius: 4px; border-bottom: 3px solid #004494; }
        
        .stat-card { border-radius: 8px; padding: 20px; margin-bottom: 15px; display: flex; align-items: center; transition: transform 0.2s; }
        .stat-card:hover { transform: scale(1.02); }

        /* Color Palette */
        .bg-blue-dark { background-color: #1a4a8e; }
        .bg-green-dark { background-color: #1e7e34; }
        .bg-blue-accent { background-color: #2c5ba1; }
        
        /* Action Box Styling */
        .action-card { background-color: #162a47; border: 2px solid #3366cc; border-radius: 12px; padding: 30px; text-align: center; cursor: pointer; height: 100%; transition: all 0.3s; }
        .action-card:hover { background-color: #1e3a63; border-color: #4da3ff; }
        .action-icon { font-size: 3.5rem; margin-bottom: 15px; display: block; }
        
        .icon-box { font-size: 2.8rem; margin-right: 20px; width: 70px; text-align: center; }
        .stat-label { font-size: 1rem; display: block; color: #d1d1d1; }
        .stat-value { font-size: 2.2rem; font-weight: bold; line-height: 1; }
        
        a{ text-decoration: none;}
    </style>

        <div class="container-fluid mt-1">
        
        @if(session('status'))
            <div class="alert alert-warning alert-dismissible fade show text-dark fw-bold p-4 fs-4" role="alert" style="border: 2px solid #333;">
                <i class="fas fa-check-circle me-3 display-6"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4 mb-5 mt-2">
            <div class="col-lg-4">
                <div class="header-box mb-4"><i class="fas fa-motorcycle me-2"></i>BIKE</div>
                <div class="stat-card bg-blue-dark">
                    <div class="icon-box"><i class="fas fa-list-ol"></i></div>
                    <div><span class="stat-label">Total Slots:</span><span class="stat-value text-info">{{$total_bike_slots}}</span></div>
                </div>
                <div class="stat-card bg-green-dark">
                    <div class="icon-box"><i class="fas fa-check-circle"></i></div>
                    <div><span class="stat-label">Available:</span><span class="stat-value">{{$available_bike_slots}}</span></div>
                </div>
                <div class="stat-card bg-blue-accent">
                    <div class="icon-box text-danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div><span class="stat-label">Occupied:</span><span class="stat-value text-warning">{{$occupied_bike_slots}}</span></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="header-box mb-4"><i class="fas fa-car me-2"></i>CAR</div>
                <div class="stat-card bg-blue-dark">
                    <div class="icon-box"><i class="fas fa-list-ol"></i></div>
                    <div><span class="stat-label">Total Slots:</span><span class="stat-value text-info">{{$total_car_slots}}</span></div>
                </div>
                <div class="stat-card bg-green-dark">
                    <div class="icon-box"><i class="fas fa-check-circle"></i></div>
                    <div><span class="stat-label">Available:</span><span class="stat-value">{{$available_car_slots}}</span></div>
                </div>
                <div class="stat-card bg-blue-accent">
                    <div class="icon-box text-danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div><span class="stat-label">Occupied:</span><span class="stat-value text-warning">{{$occupied_car_slots}}</span></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="header-box mb-4"><i class="fas fa-truck me-2"></i>TRUCK</div>
                <div class="stat-card bg-blue-dark">
                    <div class="icon-box"><i class="fas fa-list-ol"></i></div>
                    <div><span class="stat-label">Total Slots:</span><span class="stat-value text-info">{{$total_truck_slots}}</span></div>
                </div>
                <div class="stat-card bg-green-dark">
                    <div class="icon-box"><i class="fas fa-check-circle"></i></div>
                    <div><span class="stat-label">Available:</span><span class="stat-value">{{$available_truck_slots}}</span></div>
                </div>
                <div class="stat-card bg-blue-accent">
                    <div class="icon-box text-danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div><span class="stat-label">Occupied:</span><span class="stat-value text-warning">{{$occupied_truck_slots}}</span></div>
                </div>
            </div>
        </div>
        <hr class="my-5" style="border-color: #3366cc;">
            
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>