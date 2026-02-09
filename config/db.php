<?php
    $conn = new mysqli("localhost","root","","student_mvc",3306);
    if(!$conn){
        echo '<h1>Connaction Is Error : '.mysqli_connect_error().'</h1>';
    }
?>