<?php
$student_id = $_POST["id"];
 $name = $_POST["first_name"];
 $trackname = $_POST["last_name"];
 $size=$_POST['ssize'];
 $com=$_POST['comii'];
 $out=$_POST['outt'];
$conn = mysqli_connect("localhost","root","","shop")  or die("Connection Failed");

$sql = "UPDATE jan SET name = '{$name}',trackname = '{$trackname}',size = '{$size}',comiin = '{$com}',outt = '{$out}' WHERE id = {$student_id}";

if(mysqli_query($conn, $sql)){
  echo 1;
}else{
  echo 0;
}
?>
