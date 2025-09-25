<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a href="./"> <img src="./public/logo.png" alt="LOGO HERE"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="./">Home</a>
                </li>
                
                <?php if (isset($_SESSION['user']['username'])) { ?>
                    <li class="nav-item"> <a class="nav-link" href="?ask=true">Ask A Questions</a> </li>
                    <li class="nav-item"><a class="nav-link" href="?u-id=<?php echo $_SESSION['user']['user_id'] ?>">My Questions</a></li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="?latest=true">Latest Questions</a>
                </li>
                <?php if (isset($_SESSION['user']['username'])) { ?>
                    <li class="nav-item"> <a class="nav-link" href="./server/request.php?Logout=true">Logout</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="?login=true">Login</a></li>
                    <li class="nav-item"> <a class="nav-link" href="?signup=true">Signup</a></li>
                <?php } ?>

                <li class="nav-item"> <a class="nav-link " href="#">
                        <?php if (isset($_SESSION["user"])) {
                            echo "Welcome (" . ucfirst( $_SESSION["user"]["username"]).")";
                        } ?>
                    </a>

                </li>




            </ul>
            <form class="d-flex" role="search" action="">
                <input class="form-control me-2" name="search" type="search" placeholder="Search Questions" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search </button>
            </form>
        </div>
    </div>
</nav>