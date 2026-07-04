<?php

$student_id = $_POST["id"];

$conn=mysqli_connect("localhost","root","","shop") or die("Connection Failed");

$sql = "DELETE FROM jan WHERE id = {$student_id}";

if(mysqli_query($conn, $sql)){
  echo 1;
}else{
  echo 0;
}

?>
