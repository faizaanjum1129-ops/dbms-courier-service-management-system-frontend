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
$sql="insert into shipment(shipment_id,tracking_number,sender_id,receiver_id,origin,destination,shipment_date,shipping_fee,shipment_status,shipment_employee)values('$_POST[shipment_id]','$_POST[tracking_number]','$_POST[sender_id]','$_POST[receiver_id]','$_POST[origin]','$_POST[destination]','$_POST[shipment_date]','$_POST[shipping_fee]','$_POST[shipment_status]','$_POST[shipment_employee]')";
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