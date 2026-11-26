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
$sql="insert into payment(payment_id,payment_shipment_id,payment_date,payment_method,payment_shipping_fee,additional_charges,discount,total_amount,payment_status)values('$_POST[payment_id]','$_POST[payment_shipment_id]','$_POST[payment_date]','$_POST[payment_method]','$_POST[payment_shipping_fee]','$_POST[additional_charges]','$_POST[discount]','$_POST[total_amount]','$_POST[payment_status]')";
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