<?php

$student_id = $_POST["id"];

$conn = mysqli_connect("localhost","root","","shop") or die("Connection Failed");

$sql = "SELECT * FROM jan WHERE id = {$student_id}";
$result = mysqli_query($conn, $sql) or die("SQL Query Failed.");
$output = "";
if(mysqli_num_rows($result) > 0 ){

  while($row = mysqli_fetch_assoc($result)){
    $output .= "<tr>
      <td width='90px'>Name</td>
      <td><input type='text' id='edit-fname' value='{$row["name"]}'>
          <input type='text' id='edit-id' hidden value='{$row["id"]}'>
      </td>
    </tr>
    <tr>
      <td>Track Name</td>
      <td><input type='text' id='edit-lname' value='{$row["trackname"]}'></td>
    </tr>
    <tr>
    <td>size</td>
    <td><input type='text' id='edit-size' value='{$row["size"]}'></td>
    </tr>
    <tr>
    <td>Track Name</td>
    <td><input type='text' id='edit-com' value='{$row["comiin"]}'></td>
    </tr>
    <tr>
    <td>Track Name</td>
    <td><input type='text' id='edit-out' value='{$row["outt"]}'></td>
    </tr>
    <tr>
      <td></td>
      <td><input type='submit' id='edit-submit' value='save'></td>
    </tr>";

  }

    mysqli_close($conn);

    echo $output;
}else{
    echo "<h2>No Record Found.</h2>";
}

?>
