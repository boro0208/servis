<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel 12 Custom User Dashboard - itstuffsolutions.io</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
</head>

<body>

    <main>
        <div class="container py-4">
            <header class="pb-3 mb-4 border-bottom">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-1 float-end">
                            <p class="text-center"><a href="{{ route('login') }}" class="link-dark">Login</a>
                            </p>
                        </div>
                        <div class="col-1 float-end">
                            <p class="text-center"><a href="{{ route('register') }}" class="link-dark">Registration</a>
                            </p>
                        </div>
                    </div>
                </div>

            </header>

        </div>
    </main>

</body>

</html>
