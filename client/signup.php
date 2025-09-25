<div class="container">

    <center>
        <h1>Signup</h1>
    </center>

    <form action="./server/request.php" method="POST">
        <div class="mb-3 col-6 offset-sm-3">
            <label for="username" class="form-label">User Name</label>
            <input type="text" name="username" class="form-control" id="username" placeholder="Enter you name" required>
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="email" class="form-label">User Email</label>
            <input type="text" name="email" class="form-control" id="email" placeholder="Enter you email" required>
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="password" class="form-label">User Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter you password" required>
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="address" class="form-label">User Address</label>
            <input type="text" name="address" class="form-control" id="address" placeholder="Enter you address" required>
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <button type="submit" name="signup" class="btn btn-primary">Signup</button>

        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <p>already have an account? <a style="text-decoration:none;" href="?login=true">Login</a></p>

        </div>


    </form>

</div>