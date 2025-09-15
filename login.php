<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .group{
            position: relative;
        }

        input{
            font-size: 16px;
            padding: 5px 1px 10px 5px;
            display: block;
            margin-top: 1.5rem;
            color: #0a2540;
            width: 500px;
            outline: none;
            background: transparent;
            border: none;
            border-bottom: 1px solid #0a2540;
        }
        label{
            position: absolute;
            left: 5px;
            top: 15px;
            font-family: sans-serif;
            font-size: 16px;
        }
        input:focus+label, input:not(:placeholder-shown)+ label{
            top: -16px;
            font-size: 14px;
            color: #0a2540;
            transition: 0.3s;
        }
        input:focus{
            border-width: 2px;
            border-bottom-color:#0a2540 ;
        }
        
        button{
            margin-top: 1.5rem;
            width: 500px;
            /* height: 2.5rem; */
            border: none;
            padding: 12px 12px;
            background: linear-gradient(45deg, #0a2540, #000);
            color: white;
            border-radius: 20px;
            font-size: 18px;
            font-family: sans-serif;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.8) ;
        }
        button:hover{
            box-shadow: 0 6px 15px rgba(0, 0, 0, 1);
            transform: translateY(-4px);
            transition: 0.7s;
        }
    </style>
</head>

<body>
    <div class="container-fluid" style="border: 1px solid black; height: 690px;">
    <div class="row">
        <div class="col-md-6 d-none d-md-block image-side">
            <img class="img-fluid" style="height: 690px;" src="img/firstpic.jpg" alt="">
        </div>


        <div class="col-md-6" style="display: flex; align-items: center; flex-direction: column;">
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger mt-2 mb-2 w-75">
                    <?= $_SESSION['error']?>
                </div>
                <?php endif ?>

                <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success mt-2 mb-2 w-75">
                    <?= $_SESSION['success']?>
                </div>
                <?php endif ?>

            <h2 style="text-align: center; margin-top: 5rem; font-family: sans-serif; font-weight: 700; color: #0a2540">Sign Account</h2>
            <p style="color: grey; text-align: center;">Join the community</p>
            <form action="val.php" method="post">
                <div class="group">
                <input type="text" name="firstname" id="" placeholder=" ">
                <label for="">First name</label>
                </div>

                <div class="group">
                <input type="text" name="lastname" id="" placeholder=" ">
                <label for="">Last name</label>
                </div>

                <div class="group">
                    <input type="text" name="username" id="" placeholder="">
                    <label for="">Username</label>
                </div>
                <div class="group">
                    <input type="email" name="email" id="" placeholder=" ">
                    <label for="">Email address</label>
                </div>
                <div class="group">
                    <input type="password" name="password" id="" placeholder=" ">
                    <label for="">Password</label>
                </div>
                <div class="group">
                    <input type="password" name="confirm" id="" placeholder=" ">
                    <label for="">Confim password</label>
                </div>

                <div class="group">
                    <input type="tel" name="phone" id="" placeholder=" ">
                    <label for="">Phone number</label>
                </div>

                <button>Login</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>

<?php unset($_SESSION['error'], $_SESSION['success'])?>