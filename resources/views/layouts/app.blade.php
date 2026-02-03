<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
</head>

<body>

    <main>
        <div class="container py-4">
            @include('layouts.menu')

            <!-- Page Content -->
            <div class="page-wrapper">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

        </div>
    </main>

</body>

</html>
