<div class="container ">

    <center>
        <h1>Login</h1>
    </center>

    <form action="./server/request.php" method="POST">

        <div class="mb-3 col-6 offset-sm-3">
            <label for="email" class="form-label">User Email</label>
            <input type="text" name="email" class="form-control" id="email" placeholder="Enter you email">
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="password" class="form-label">User Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter you password">
        </div>

        <div class="mb-3 col-6 offset-sm-3">
            <button type="submit" name="login" class="btn btn-primary">Login</button>

        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <p>if you don't have any account ! <a style="text-decoration:none;" href="?signup=true">Signup</a></p>

        </div>


    </form>

</div>