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
$sql="insert into delivery(delivery_id,delivery_shipment_id,delivery_employee_id,delivery_date,delivery_status,received_by)values('$_POST[delivery_id]','$_POST[delivery_shipment_id]','$_POST[delivery_employee_id]','$_POST[delivery_date]','$_POST[delivery_status]','$_POST[received_by]')";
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