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
$sql="insert into shipment_item(item_id,item_shipment_id,item_name,item_description,quantity,item_weight)values('$_POST[item_id]','$_POST[item_shipment_id]','$_POST[item_name]','$_POST[item_description]','$_POST[quantity]','$_POST[item_weight]')";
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