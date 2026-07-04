<?php
$con = mysqli_connect("localhost","root","","shop") or die("conniction filed");
$sql = "SELECT * FROM jan";

$result = mysqli_query($con,$sql) or die("query filed");
$output = "";
if(mysqli_num_rows($result) >0){
       $output = '<table border="1" width="100%" cellspacing="0" cellpadding="10px">
              <tr>
                  <th width="60px">Id</th>
                  <th>Name</th>
                  <th>trackName</th>
                  <th>size</th>
                  <th>comiin</th>
                  <th>outt</th>
              </tr>';
         while($row = mysqli_fetch_assoc($result)){
               $output .= "<tr><td align='center'>{$row["id"]}</td>
                <td>{$row["name"]}</td>
                <td> {$row["trackname"]}</td>
                <td>{$row["size"]}</td>
                <td>{$row["comiin"]}</td>
                <td>{$row["outt"]}</td>
               </tr>";
         }
         $output .= "</table>";
         mysqli_close($con);
         echo $output;
}
else
{
     echo "<h2>record not found</h2>";
}


?>
