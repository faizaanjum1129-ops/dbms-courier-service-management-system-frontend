<?php
$servername="localhost";
$username="root";
$password="";
$dbname="db_csms";
$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn)
{
echo"not connected";
}
else
{
echo "connected";
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{
$sql="insert into customer(customer_id,customer_name,phone,email,address)values('$_POST[customer_id]','$_POST[customer_name]','$_POST[phone]','$_POST[email]','$_POST[address]')";
if(mysqli_query($conn,$sql))
{
echo"successfully inserted";
}
else
{
echo "not done";
}
}
mysqli_close($conn);
?>