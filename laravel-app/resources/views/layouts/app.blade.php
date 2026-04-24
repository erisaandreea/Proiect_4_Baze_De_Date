<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?php echo $title ?? 'Erisa Andreea photograph'; ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo asset('assets/favicon.ico'); ?>" />
    <!-- Doar CSS-ul local, fara Google Fonts -->
    <link href="<?php echo asset('css/styles.css'); ?>" rel="stylesheet" />
</head>
<body id="page-top">

    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="<?php echo route('home'); ?>">Erisa Andreea photograph</a>
            <button class="navbar-toggler navbar-toggler-right" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                    aria-controls="navbarResponsive" aria-expanded="false"
                    aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a class="nav-link <?php echo (request()->is('/')) ? 'active' : ''; ?>"
           href="<?php echo route('home'); ?>">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (request()->is('about')) ? 'active' : ''; ?>"
           href="<?php echo route('about'); ?>">About</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (request()->is('projects')) ? 'active' : ''; ?>"
           href="<?php echo route('projects'); ?>">Projects</a>
    </li>

    <?php if(auth()->check()): ?>
        <?php if(auth()->user()->rol === 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link <?php echo (request()->is('admin')) ? 'active' : ''; ?>"
               href="<?php echo route('admin'); ?>">Admin</a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo route('logout'); ?>">Logout</a>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link <?php echo (request()->is('contact')) ? 'active' : ''; ?>"
               href="<?php echo route('login'); ?>">Login</a>
        </li>
    <?php endif; ?>
</ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer bg-black small text-center text-white-50">
        <div class="container px-4 px-lg-5">
            Copyright &copy; PhotoApp <?php echo date('Y'); ?>
        </div>
    </footer>

    <!-- JS la final ca sa nu blocheze incarcarea paginii -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo asset('js/scripts.js'); ?>"></script>
    <!-- Font Awesome la final -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</body>
</html>