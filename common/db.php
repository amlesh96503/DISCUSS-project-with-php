<?php

$servername= "sql305.infinityfree.com	
";
$username= "if0_39183814	";
$password= "letstalk2016";
$database= "if0_39183814_discuss";

$conn = new mysqli($servername,$username,$password,$database);

if($conn->connect_error){
    die("not connected with db".$conn->connect_error);
}

?>