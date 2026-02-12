<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Parking Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #0b1a30; 
            color: #ffffff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .bg-overlay {
            flex: 1;
            background: linear-gradient(rgba(11, 26, 48, 0.85), rgba(11, 26, 48, 0.85)), url("data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/bg.jpg'))) }}");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .login-card {
            background-color: #ffffff;
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .login-card .card-header {
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            padding: 15px;
            text-transform: uppercase;
            border: none;
        }
    </style>
</head>
<body>
    <div class="bg-overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card login-card shadow-lg">
                        <div class="card-header text-center">
                            <i class="fas fa-user-circle me-2"></i>Login
                        </div>
                        <div class="card-body p-4">
                            @if ($errors->any())
                                <div class="alert alert-danger p-2 mb-3">
                                    <ul class="mb-0 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('login.process') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label text-dark fw-bold">Email Address</label>
                                    <input type="email" name="email" class="form-control" required autofocus>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-dark fw-bold">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary fw-bold">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
