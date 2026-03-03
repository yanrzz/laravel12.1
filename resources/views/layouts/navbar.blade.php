<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Web ku</title>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid d-flex flex-column align-items-center">

            <form class="d-flex w-50 justify-content-center mt-3">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-light" type="submit" style="background-color: black">Search</button>
            </form>

            <div class="mt-2">
                <ul class="navbar-nav d-flex flex-row gap-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Sepatu') ? 'active' : '' }}" href="/Sepatu">Sepatu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Sandal') ? 'active' : '' }}" href="/Sandal">Sandal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Tas') ? 'active' : '' }}" href="/Tas">Tas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Aksesoris') ? 'active' : '' }}" href="/Aksesoris">Aksesoris</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Pakaian') ? 'active' : '' }}" href="/Pakaian">Pakaian</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>