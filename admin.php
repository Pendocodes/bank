<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-2">

            </div>

            <div class="col-10">
                <div class="card table table-responsive">
                    <div class="card-header">

                    </div>
                    <div class="card-body">
                        <table class="table table-responsive">
                            <tr>
                                <th>
                                    Names
                                </th>
                                <th>Email</th>
                                <th>Account number</th>
                                <th>Phone number</th>
                                <th>Password</th>
                            </tr>

                            <?php
                            include 'dbh.php';
                            $sql = "SELECT * FROM bankregistration";
                            $query = mysqli_query($conn, $sql);

                            // $users = mysqli_fetch_assoc($query);
                            ?>

                            <?php
                            while ($users = mysqli_fetch_assoc($query)) :
                            ?>
                                <tr>
                                    <td><?= $users["firstname"] . " " . $users['lastname']?></td>
                                    <td><?= $users["email"] ?></td>
                                    <td><?= $users["account_number"] ?></td>
                                    <td><?= $users["phonenumber"] ?></td>
                                    <td><?= $users["password"]?></td>

                                </tr>
                            <?php endwhile ?>
                        </table>




                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>