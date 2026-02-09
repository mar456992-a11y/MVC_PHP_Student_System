<?php
    include './models/student_model.php';

     $action = $_GET['action']??'list';

     if($action == 'list'){
        $students = getAll();
        include './views/student_list.php';
     }

     if($action == 'create'){
       include './views/createList.php';
     }

     if($action == 'store'){
        $profile = time().$_FILES['profile']['name'];
        move_uploaded_file($_FILES['profile']['tmp_name'],'./uploads/'.$profile);
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $score = $_POST['score'];
        $grade = $_POST['grade'];
        insertStudent($name,$gender,$score,$grade,$profile);
        header('location: index.php');
     }

     if($action == 'getone'){
      $id = $_GET['id'];
      $getDataStudent = getOneStudent($id);
      $student = mysqli_fetch_assoc($getDataStudent);
        include './views/editlist.php';
     }
     
     if($action == 'update'){
      $id = $_POST['id'];
       $name = $_POST['name'];
       $gender = $_POST['gender'];
       $score = $_POST['score'];
       $grade = $_POST['grade'];

       $oldData = getOneStudent($id)->fetch_assoc();
       $oldImage = $oldData['profile'];

       if(!empty($_FILES['profile']['name'])){
         $newImage = time().$_FILES['profile']['name'];
         if(file_exists('./uploads/'.$oldImage)){
            unlink('./uploads/'.$oldImage);
         }

          move_uploaded_file($_FILES['profile']['tmp_name'],'./uploads/'.$newImage);
         
       }else{
         $newImage=$oldImage;
       }
        upDateStudent($name,$gender,$score,$grade,$newImage,$id);

        header('location: index.php');
     }

     if($action == 'delete'){
      $id=$_GET['id'];
      $oldData = getOneStudent($id)->fetch_assoc();
      $imageDelete = $oldData['profile'];
      if(file_exists('./uploads/'.$imageDelete)){
         unlink('./uploads/'.$imageDelete);
      }
      deleteStudent($id);
       header('location: index.php');
     }
   
    
?>