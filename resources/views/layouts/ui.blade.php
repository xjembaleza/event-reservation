<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gagi May Event Pala - Reservation System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>

        body {
            background-color: #f5f1e8;
            background-image: url('images/bg.png');
            
            
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        .status-pending    { background-color: #ffc107; color: #000; }
        .status-confirmed  { background-color: #198754; color: #fff; }
        .status-cancelled  { background-color: #dc3545; color: #fff; }

        
.services-grid{
    display:grid;

    grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));

    gap:20px;

    width:100%;
}

.service-card{
    width:100%;

    padding:20px;

    box-sizing:border-box;

    overflow:hidden;
}

.service-card img{
    width:100%;

    height:180px;

    object-fit:cover;

    border-radius:12px;
}
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-expand-lg" style="background: linear-gradient(135deg, #1c655d, #c5bb93) !important">
        <div class="container-fluid">
            <a class="navbar-brand" href="/home">
                <i class="bi bi-stars"></i> 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="/home">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/venues">
                            <i class="bi bi-geo-alt"></i> Venues
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/reservation/list">
                            <i class="bi bi-calendar-check"></i> Reservations
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/reservation/new">
                            <i class="bi bi-plus-circle"></i> New Reservation
                        </a>
                    </li>

                    {{-- AUTHORIZATION SECTION --}}
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="/reservation/list">
                                <i class="bi bi-calendar-check"></i> My Reservations
                            </a>
                        </li>

                        @if(auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/dashboard">
                                <i class="bi bi-speedometer2"></i> Admin
                            </a>
                        </li>
                        @endif
                    @endauth

                    @guest
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <div class="container my-4">
        <div class="row">
            <div class="col-md-12">
                <h3>@yield('title')</h3>
                @yield('content')
            </div>
        </div>
    </div>
    

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@yield('script')
</html>