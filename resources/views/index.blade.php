<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate The Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/index.css" rel="stylesheet">
    <link rel="icon" href="images/rtg.png" type>


</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">RateTheGame</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-4 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/games">Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/rating">Rating</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="article`  ">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="about">About</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <h3 class="fw-bold">New & Notable</h3>
        <div class="row mt-3">
            <div class="col-md-8">
                <img src="images/er.avif" width="600">
                <h5 class="mt-2">Elden Ring</h5>
                <p>Play the game now!</p>
            </div>

            <div class="col-md-4">
                <h5 class="">Featured Games Trailer</h5>

                <!--Trailer-->
                <div class="d-flex mt-3">
                    <img src="" class="side-thumb">
                    <div class="ms-3">
                        <b>Grand Theft Auto VI Trailer 2</b><br>
                        Watch the new "GTA VI" Trailer
                    </div>
                </div>

                <div class="d-flex mt-3">
                    <img src="" class="side-thumb">
                    <div class="ms-3">
                        <b>007 First Light – Trailer</b><br>
                        Watch the new “007 First Light” Trailer
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <h4 class="fw-bold">New Release</h4>
        <p>Welcome to Market!</p>


        <!--Baris 1-->
        <div class="row">
            <div class="col-3 game-card">
                <img src="\images\gi.jpeg" width="200">
                <p class="mt-2">Genshin Impact</p>
                <span class="rating-box">3.4</span>
            </div>

            <div class="col-3 game-card">
                <img src="\images\df.jpg" width="200">
                <p class=" mt-2">Delta Force</p>
                <span class="rating-box yellow">6.7</span>
            </div>

            <div class="col-3 game-card">
                <img src="\images\wuwa.jpg" width="200">
                <p class="mt-2">Wuthering Waves</p>
                <span class="rating-box green">8.9</span>
            </div>

            <div class="col-3 game-card">
                <img src="\images\valo.jpg" width="175  ">
                <p class="mt-2">Valorant</p>
                <span class="rating-box green">7.5</span>
            </div>
        </div>

        <hr>

        <h4 class="fw-bold">Upcoming Release</h4>
        <p>On The Way</p>

        <div class="row">
            <div class="col-3 game-card">
                <img src="\images\varsa.jpg" width="175">
                <p class="mt-2">Varsapura</p>
            </div>

            <div class="col-3 game-card">
                <img src="">
                <p class="mt-2">Grand Theft Auto VI</p>
            </div>

            <div class="col-3 game-card">
                <img src="">
                <p class="mt-2">007 First Light</p>
            </div>

            <div class="col-3 game-card">
                <img src="">
                <p class="mt-2">RE : Requiem</p>
            </div>
        </div>

        <hr>

        <h4 class="fw-bold">Article</h4>
        <div class="row mt-3">
            <div class="col-3">
                <img src="" class="hero-img">
                <p class="mt-2"><b>Valorant News</b><br>New Agent, Veto!</p>
            </div>

            <div class="col-3">
                <div class="article-box"></div>
            </div>
            <div class="col-3">
                <div class="article-box"></div>
            </div>
            <div class="col-3">
                <div class="article-box"></div>
            </div>
        </div>

    </div>

    <!--Footer-->
    <div class="footer text-center">
        <h5>RateTheGame</h5>
        <p>Your Rating website. Free for All.</p>
    </div>

    <!--Js-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>