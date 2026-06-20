<?php 
include 'connection.php';

if (empty($session_login)) {
    $isMember = false;
} else {
    $isMember = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="video.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark navbar-custom">
        <div class="container-fluid">
            <img src="assets/logo.png" width="40px" height="40px">
            <a class="navbar-brand" href="#">Ardian Collection</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto justify-content-end">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">Home</a>
                    </li>

                    <?php if (empty($session_login)): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="membership.php">Membership</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php endif ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <br>
    
    <h3 class="heading">Video Gallery</h3>

    <div class="containter"> 
        <div class="row mx-auto">
            <div class="col-sm-4 py-2 lh-sm">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="assets/membership.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Mahar</h5>
                        <p class="card-text">Mudah</p>
                        <?php if ($isMember) : ?>
                            <a href="video1_member.php" class="btn btn-primary">Training</a>
                        <?php else : ?>
                            <a href="video1_free.php" class="btn btn-primary">Training</a>
                        <?php endif ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 py-2 lh-sm">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="assets/membership.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Mahar</h5>
                        <p class="card-text">Mudah</p>
                        <?php if ($isMember) : ?>
                            <a href="video1_member.php" class="btn btn-primary">Training</a>
                        <?php else : ?>
                            <a href="video1_free.php" class="btn btn-primary">Training</a>
                        <?php endif ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 py-2 lh-sm">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="assets/membership.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Mahar</h5>
                        <p class="card-text">Mudah</p>
                        <?php if ($isMember) : ?>
                            <a href="video1_member.php" class="btn btn-primary">Training</a>
                        <?php else : ?>
                            <a href="video1_free.php" class="btn btn-primary">Training</a>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
