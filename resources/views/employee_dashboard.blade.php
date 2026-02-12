@include('layouts.employee_header')
@include('layouts.statuss')
            <div class="row g-4">
            <div class="col-md-4">
                <div class="action-card">
                    <i class="fas fa-plus-circle action-icon text-success"></i>
                    <a href={{ Route('select_slot') }}><h3>Park Vehicle</h3></a>
                    <p class="text-white">Register a new vehicle entry</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="action-card">
                    <i class="fas fa-external-link-alt action-icon text-danger"></i>
                    <a href={{ Route('exit_parking') }}><h3>Exit Vehicle</h3></a>
                    <p class="text-white">Process vehicle departure and billing</p>
                </div>
            </div>  
            <div class="col-md-4">
                <div class="action-card">
                    <i class="fas fa-parking action-icon text-primary"></i>
                    <a href={{ Route('parking_list') }}><h3>Currently Parked</h3></a>
                    <p class="text-white" >View live list of all parked vehicles</p>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>