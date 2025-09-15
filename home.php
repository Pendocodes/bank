<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/fontawesome-free-6.6.0-web/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .custom-navbar {
            background-color: #0a2540;
            color: white;
            height: auto;
            font-family: sans-serif;
        }

        .home {
            /* border: 1px solid black; */
            height: 500px;
            background-image: url(/bank/img/photo_2025-07-31_21-07-41.jpg);
            background-size: cover;
        }

        .btn {
            background-color: #28a745;
            outline: none;
            border-radius: 18px;
        }

        .btn:hover {
            background-color: #2ab8a5;
            transition: ease-in 1;
        }

        a {
            text-decoration: none;
        }

        .terms {
            /* border: 1px solid red; */
            background-color: #0a2540;
            width: 100%;
            height: 200px;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            justify-content: space-around;
        }

        .condition {
            /* border: 1px solid red; */
            width: 800px;

            /* height: 100px; */
            margin-left: 5rem;

        }

        .condition a {
            text-decoration: none;
            color: white;
            font-family: sans-serif;
            font-size: 15px;
        }

        .condition ul {
            display: flex;
            list-style: none;
            justify-content: space-between;
        }

        .face {
            /* border: 1px solid white; */
            height: 100px;
            width: 150px;
            color: white;
        }

        .face a {
            color: white;
            text-decoration: none;
        }

        .all {
            width: 600px;
            height: 50px;
            border: 1px solid white;
            margin-left: 10.3rem;
            color: white;
            font-family: sans-serif;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <nav class="navbar navbar-expand-lg py-4 px-5 custom-navbar">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1 text-white">
                            <h3 style="font-weight: 700;">Pendo Finance</h3>
                        </span>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse me-5" id="navbarSupportedContent" style="display: flex; justify-content: end;">
                            <div>
                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                    <li class="nav-item pe-4">
                                        <a class="nav-link active text-white" aria-current="page" href="#">Our Company</a>
                                    </li>
                                    <li class="nav-item pe-5">
                                        <a class="nav-link text-white" href="/transfer.html">Transfer</a>
                                    </li>
                                    <li class="nav-item dropdown pe-5">
                                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Languges
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#">English</a></li>
                                            <li><a class="dropdown-item" href="#">French</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item" href="#">Spanish</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item pe-5">
                                        <a class="nav-link text-white" href="#services">Our services</a>
                                    </li>
                                    <li class="nav-item pe-5">
                                        <a class="nav-link text-white" href="#footer">Contact Us</a>
                                    </li>
                                    <li class="nav-item pe-5">
                                        <a class="nav-link text-white" href="/login.html">logout</a>
                                    </li>


                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <section>
                    <div class="home mt-1 rounded-top-3 d-flex align-items-center">
                        <div style="height: 250px; width: 400px; margin-left: 4.5rem;">
                            <h1 style="line-height: 60px; font-family: sans-serif; font-weight: 600;">Connecting all your banking needs</h1>
                            <p style="font-size: 18px; font-family: sans-serif;">Making It Easy For You</p>
                            <button type="submit" class="btn px-3">Find out more</button>
                        </div>
                    </div>
                </section>

                <section id="services" class="ms-5" style="background-color: rgba(247, 244, 244, 0.411); height: 440px;">
                    <h3 class="text-center py-4" style="font-family: sans-serif;">Our services and products that are right for you</h3>
                    <div style="display: flex; gap: 1.5rem;">
                        <div class="card mx-3 py-4" style="width: 18rem; height: 19rem;">
                            <div class="card-body">
                                <i class="fa fa-laptop" style="font-size:30px;color:#28a745"></i>
                                <h6 class="card-subtitle mb-2 py-4 text-body-secondary" style="font-family: sans-serif;">Transfer</h6>
                                <p class="card-text text-body-secondary">Explore the power of simpler and smarter banking. Bank online with over 250 service</p>
                                <a href="/transfer.html" class="card-link" style="font-family: sans-serif; font-size: 14px; font-weight: 600; color: #0a2540;">Apply here</a>
                            </div>
                        </div>

                        <div class="card py-3" style="width: 18rem; height: 19rem;">
                            <div class="card-body">
                                <i class="fa fa-laptop" style="font-size:30px;color:#28a745"></i>
                                <h6 class="card-subtitle mb-2 py-4 text-body-secondary" style="font-family: sans-serif;">Online Business</h6>
                                <p class="card-text text-body-secondary">Explore the power of simpler and smarter banking. Bank online with over 250 service</p>
                                <a href="#" class="card-link" style="font-family: sans-serif; font-size: 14px; font-weight: 600; color: #0a2540;">Apply here</a>
                            </div>
                        </div>

                        <a href="">
                            <div class="card py-3" style="width: 18rem; height: 19rem;">
                                <div class="card-body">
                                    <i class="fa fa-laptop" style="font-size:30px;color:#28a745"></i>
                                    <h6 class="card-subtitle mb-2 py-4 text-body-secondary" style="font-family: sans-serif;">Online Business</h6>
                                    <p class="card-text text-body-secondary">Explore the power of simpler and smarter banking. Bank online with over 250 service</p>
                                    <a href="#" class="card-link" style="font-family: sans-serif; font-size: 14px; font-weight: 600; color: #0a2540;">Apply here</a>
                                </div>
                            </div>

                        </a>


                        <div class="card py-3" style="width: 18rem; height: 19rem;">
                            <div class="card-body">
                                <i class="fa fa-laptop" style="font-size:30px;color:#28a745"></i>
                                <h6 class="card-subtitle mb-2 py-4 text-body-secondary" style="font-family: sans-serif;">Online Business</h6>
                                <p class="card-text text-body-secondary">Explore the power of simpler and smarter banking. Bank online with over 250 service</p>
                                <a href="#" class="card-link" style="font-family: sans-serif; font-size: 14px; font-weight: 600; color: #0a2540;">Apply here</a>
                            </div>
                        </div>
                    </div>
                </Section>
                <section id="footer">
                    <div class="terms">
                        <div class="condition">
                            <ul>
                                <li><a href="">Terms and Conditions</a></li>
                                <li><a href="">Privacy Policy</a></li>
                                <li><a href="">Referrals</a></li>
                                <li><a href="">Whistleblower Policy</a></li>
                                <li><a href="">FlexiCredit Terms and Conditions</a></li>
                            </ul>
                        </div>
                        <div class="face">
                            <a href="">
                                <h2>facebook & twitter</h2>
                            </a>
                            <!-- <img src="asset/img/photo_2025-01-09_01-01-29.jpg" alt=""> -->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>