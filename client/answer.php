<div class="container">
    <div class="offset-sm-1">
        <h5>Answer : </h5>
        <?php

        $query = "SELECT * FROM `answer` WHERE `question_id` = '$qid'";
        $result = mysqli_query($conn, $query);
        foreach ($result as $row) {
            $answer = $row['answer'];
            echo " 
         <div class='row'> 
         <p class='answer-wraper'>$answer</p>
         </div>
         ";
        }

        ?>
    </div>
</div>