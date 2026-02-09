<?php
    include './config/db.php';
    function getAll(){
        global $conn;
        return $conn->query("SELECT *FROM student_mvc_tbl");
    }
    
    function insertStudent($name,$gender,$score,$grade,$profile){
        global $conn;
        return $conn->query("INSERT INTO `student_mvc_tbl`( `name`, `gender`, `score`, `grade`, `profile`) VALUES ('$name','$gender',$score,'$grade','$profile')");
    }

    function getOneStudent($id){
        global $conn;
        return $conn->query("SELECT *FROM student_mvc_tbl WHERE id=$id");
    }

    function upDateStudent($name,$gender,$score,$grade,$profile,$id){
        global $conn;
        return $conn->query("UPDATE `student_mvc_tbl` SET name ='$name',gender = '$gender', score=$score,grade='$grade',profile='$profile' WHERE `id`=$id");
    }

    function deleteStudent($id){
        global $conn;
        return $conn->query("DELETE FROM `student_mvc_tbl` WHERE `id`=$id");
    }
    
    
?>