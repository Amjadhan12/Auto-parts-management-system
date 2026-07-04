<?php

$name = $_POST["namee"];
$trackname = $_POST["tracknamee"];
 $size=$_POST['sizee'];
 $com=$_POST['comm'];
 $out=$_POST['outtt'];

$conn = mysqli_connect("localhost","root","","shop")  or die("Connection Failed");

$sql = "INSERT INTO jan(name,trackname,size,comiin,outt)  values('$name','$trackname','$size','$com','$out')";

if(mysqli_query($conn, $sql)){
  echo 1;
}else{
  echo 0;
}


?>
