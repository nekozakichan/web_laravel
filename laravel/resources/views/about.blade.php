<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Home</title>
    <link rel="icon" href="{{ asset('images/raiden2.png') }}" />
    <style>
        section {
            padding: 200px 0;
        }
    </style>
</head>
<body>
   
    <nav class="navbar navbar-expand-sm bg-secondary navbar-light">
        <div class="container-xxl">
            <a href="#intro" class="navbar-brand">
                <img src="{{ asset('images/raiden.png') }}" alt="raiden"  width="48px"/>
                <span class="fw-bold text-dark">
                    ネコちゃん
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end align-center" id="main-nav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ url('/home') }}" class="nav-link text-dark">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/about') }}" class="nav-link text-dark">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/contact') }}" class="nav-link text-dark">Contact</a>
                    </li>
                </ul>
        </div>
    </nav>

   <section id="about">
    <div class="container py-5">
        <h2 class="fw-bold text-center mb-4">About Me</h2>
        <p class="lead text-muted text-center">
            I’m John Rom, a passionate developer who enjoys learning new technologies and creating simple yet meaningful projects.
        </p>
    </div>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>  
</body>
</html>