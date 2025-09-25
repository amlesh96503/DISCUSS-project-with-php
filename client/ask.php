<div class="container">

    <center>
        <h1>Ask a Question</h1>
    </center>

    <form action="./server/request.php" method="POST">

        <div class="mb-3 col-6 offset-sm-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Enter Question">
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" id="description" placeholder="Enter Description"></textarea>
        </div>
        <div class="mb-3 col-6 offset-sm-3">
            <label for="category" class="form-label">Category</label>
            <?php
            include('category.php')

            ?>
        </div>


        <div class="mb-3 col-6 offset-sm-3">
            <button type="submit" name="ask" class="btn btn-primary">Ask a Question</button>

        </div>


    </form>

</div>