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

    <section id="intro">
        <div class="container-lg">
            <div class="row justify-content-center align-items-center">
                <div class="p-5 col-md-6 text-center text-md-start">
                    <h1>
                        <div class="display-2 fw-bold">ヤッホー, John Rom</div>
                    </h1>
                    <p class="lead my-4 text-muted">Hi, I’m Rom. I was born and raised in Bayambang, Pangasinan, where I’ve lived a pretty normal life. My days are simple—spending time with family, hanging out with friends, and going about my daily routine.</p>
                    <a href="https://www.youtube.com/watch?v=OaMPGbWFaX8" class="btn btn-primary btn-lg">click me for surprise</a>
                </div>
                <div class="p-5 col-md-6 text-center align-items-center">
                    <img src="{{ asset('images/rom.jpg') }}" alt="ネコちゃん" class="img-fluid rounded">
                </div>
            </div>
        </div>

    </section>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>  
</body>
</html>