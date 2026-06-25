<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$conn=mysqli_connect("localhost","root","","movie_ticket_booking");

$result=mysqli_query($conn,"SELECT * FROM bookings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-danger">
Admin Panel
</h2>

<a href="logout.php"
class="btn btn-dark mb-3">
Logout
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Movie</th>
<th>Show Time</th>
<th>Seat</th>
<th>Tickets</th>
<th>Delete</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['movie_name']; ?></td>
<td><?php echo $row['show_time']; ?></td>
<td><?php echo $row['seat_number']; ?></td>
<td><?php echo $row['ticket_count']; ?></td>

<td>
<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>