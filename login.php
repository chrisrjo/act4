<?php

$conn = mysqli_connect("localhost","root","","login");
if(!$conn){
    die ("kinapoy ang connection");
}
$ID = $_POST['ID']?? '';
$Password = $_POST['Password']?? '';

$sql ="SELECT * from admin where ID='$ID' and Password='$Password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo "Sucess";
    exit();
}
else{
    echo "failed";
}
mysqli_close($conn);
?>
