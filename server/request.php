 <?php

    include("../common/db.php");
    session_start();
    if (isset($_POST['signup'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $address = $_POST['address'];

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Email already exists
            header("location: /discuss/?signup=exists");
            exit;
        }

        // Insert new user
        $user = $conn->prepare("INSERT INTO users (username, email, password, address) VALUES (?, ?, ?, ?)");
        $user->bind_param("ssss", $username, $email, $password, $address);
        $result = $user->execute();

        if ($result) {
            $user_id = $conn->insert_id;
            $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user_id];
            header("location: /discuss");
        } else {
            echo "registration failed";
        }
    } else if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $username = "";
        $user_id = "";

        $query = "select * from register_user where email='$email' and password='$password'";

        $result = $conn->query($query);
        if ($result->num_rows == 1) {

            foreach ($result as $row) {
                $username = $row['username'];
                $user_id = $row['id'];
            }

            $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user_id];
            header("location: /discuss");
        } else {
            header("location: /discuss/?login=true");
        }
    } else if (isset($_GET['Logout'])) {
        session_destroy();
        header("location: /discuss");
    } else if (isset($_POST['ask'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $category_id =  $_POST['category'];
        $user_id = $_SESSION['user']['user_id'];


        $question = $conn->prepare("insert into `question` (`id`,`title`,`description`,`category_id`,`user_id`) values(NULL,'$title','$description','$category_id','$user_id');");

        $result = $question->execute();

        if ($result) {
            // echo "registration complete successfully";
            header("location: /discuss");
        } else {
            echo "question not added successfully";
        }
    } else if (isset($_POST['answer'])) {
        $answer = $_POST['answer'];
        $question_id = $_POST['question_id'];
        $user_id = $_SESSION['user']['user_id'];


        $query = $conn->prepare("insert into `answer` (`id`,`answer`,`question_id`,`user_id`) values(NULL,'$answer','$question_id','$user_id');");

        $result = $query->execute();
        if ($result) {
            // echo "registration complete successfully";
            header("location: /discuss?q-id=$question_id");
        } else {
            echo "answer is not submited ";
        }
    } else if (isset($_GET['delete'])) {
        $qid = $_GET['delete'];
        $query = $conn->prepare("delete from question where id=$qid");
        $result = $query->execute();
        if ($result) {
            $uid = $_SESSION['user']['user_id'];
            header("location: /discuss/?u-id=$uid");
        } else {
            echo "Question not deleted";
        }
    }
    ?>