<div class="container">
    <div class="row">



        <div class="col-8 main">
            <h4 class="text-center mt-3 mb-3">Question</h4>
            <?php
            include('./common/db.php');
            $query = "select * from question where id='$qid'";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $title = $row['title'];
                $desc = $row['description'];
                $cid = $row['category_id'];
                echo "  
        <div class=' detail '>
        <h4 >Question : " . $title . " </h4>
        <p>" . $desc . " </p>
        </div> ";
            }
            include("answer.php");
            ?>

            <form action="./server/request.php" method="post">
                <input type="hidden" name="question_id" value="<?php echo $qid ?>">
                <textarea class="form-control" name="answer" id="answer" placeholder="Your answer..."></textarea>
                <button class="btn btn-primary">write yourr answer</button>
            </form>
        </div>
        <div class="col-4">

            <h4 class="text-center mt-3 mb-3"> 
                    <?php

                     $categoryquery = "select name from category where id='$cid'";
                     $categoryresult = mysqli_query($conn, $categoryquery);
                     $categoryrow = mysqli_fetch_assoc($categoryresult);
                     echo ucfirst($categoryrow['name']);
                     

                    ?>
            </h4>
            <?php


            $query = "select * from question where category_id=$cid and id!=$qid ";
            $result = mysqli_query($conn, $query);
            foreach ($result as $row) {
                $title = $row['title'];
                $qid = $row['id'];

                echo "
       <div class='row questions';>
       <h4><a href='?q-id=$qid';>$title</a></h4>
       </div>
       ";
            }

            ?>
        </div>
    </div>
</div>