<?php

$conn=mysqli_connect("localhost","root","","movie_ticket_booking");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM bookings WHERE id='$id'");

header("Location: admin.php");
?>