<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --espresso: #3E2723;
        --mocha: #6F4E37;
        --caramel: #C68B59;
        --latte: #D7B899;
        --cream: #FFF8F0;
        --foam: #F5E9DC;
    }

    body {
        background-color: var(--cream);
        color: var(--espresso);
    }

    h2, h4 { color: var(--espresso); font-weight: 600; }

    /* Navbar */
    .navbar.bg-dark { background-color: var(--espresso) !important; }
    .navbar .navbar-brand { color: var(--latte); font-weight: 600; }
    .navbar .nav-link { color: var(--foam); }
    .navbar .nav-link:hover { color: var(--caramel); }

    /* Main buttons */
    .btn-primary {
        --bs-btn-bg: var(--mocha);
        --bs-btn-border-color: var(--mocha);
        --bs-btn-hover-bg: var(--espresso);
        --bs-btn-hover-border-color: var(--espresso);
        --bs-btn-active-bg: var(--espresso);
        --bs-btn-active-border-color: var(--espresso);
        --bs-btn-disabled-bg: var(--mocha);
    }

    /* Filter buttons */
    .btn-outline-primary {
        --bs-btn-color: var(--mocha);
        --bs-btn-border-color: var(--mocha);
        --bs-btn-hover-bg: var(--caramel);
        --bs-btn-hover-border-color: var(--caramel);
        --bs-btn-hover-color: #fff;
        --bs-btn-active-bg: var(--mocha);
        --bs-btn-active-border-color: var(--mocha);
        --bs-btn-active-color: #fff;
    }

    /* Tables */
    .table {
        --bs-table-bg: #fff;
        --bs-table-striped-bg: var(--foam);
        border-color: var(--latte);
    }
    .table thead th {
        background-color: var(--latte) !important;
        color: var(--espresso);
        border-color: var(--caramel);
    }

    /* Form fields */
    .form-control:focus, .form-select:focus {
        border-color: var(--caramel);
        box-shadow: 0 0 0 0.2rem rgba(198, 139, 89, 0.25);
    }
</style>
</head>

<body>

<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">Library Log</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('books.index') }}">Books</a>
            <a class="nav-link" href="{{ route('borrowings.create') }}">Borrow a Book</a>
            <a class="nav-link" href="{{ route('borrowings.index') }}">Borrowing Log</a>
        </div>
    </div>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>