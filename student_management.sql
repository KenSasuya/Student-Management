<?php
include 'db.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, email, course) VALUES ('$name','$email','$course')";
    if($conn->query($sql)){
        echo "Student added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form method="post">
  Name: <input type="text" name="name"><br>
  Email: <input type="text" name="email"><br>
  Course: <input type="text" name="course"><br>
  <input type="submit" name="submit" value="Add Student">
</form>