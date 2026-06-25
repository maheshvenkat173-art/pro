<?php
// Database Connection

$host = "localhost";
$user = "root";
$password = "";
$database = "movie_ticket_booking";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $sql = "DELETE FROM bookings WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        
    }
    else
    {
        echo mysqli_error($conn);
    }
}
// Ticket Booking
if(isset($_POST['book_ticket'])){

   $customer_name = $_POST['customer_name'];
$movie_name = $_POST['movie_name'];
$theatre_name = $_POST['theatre_name'];
$show_time = $_POST['show_time'];
$seat_number = $_POST['seat_number'];
$ticket_count = $_POST['ticket_count'];

// Check if seat is already booked
$checkQuery = "SELECT * FROM bookings
               WHERE movie_name='$movie_name'
               AND theatre_name='$theatre_name'
               AND show_time='$show_time'
               AND seat_number='$seat_number'";

$checkResult = mysqli_query($conn, $checkQuery);

if(mysqli_num_rows($checkResult) > 0){

    $error = "Seat $seat_number is already booked. Please choose another seat.";

}else{

    $sql = "INSERT INTO bookings
    (
        customer_name,
        movie_name,
        theatre_name,
        show_time,
        seat_number,
        ticket_count
    )
    VALUES
    (
        '$customer_name',
        '$movie_name',
        '$theatre_name',
        '$show_time',
        '$seat_number',
        '$ticket_count'
    )";

    if(mysqli_query($conn, $sql)){
        $success = "Movie Ticket Booked Successfully!";
    }
    else{
        $error = "Error : " . mysqli_error($conn);
    }
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Movie Ticket Booking</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
        }

        .navbar{
            background:#dc3545;
        }

        .navbar-brand{
            color:white !important;
            font-size:28px;
            font-weight:bold;
        }

        .hero{
            background:url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200') center;
            background-size:cover;
            padding:120px 30px;
            border-radius:15px;
            color:white;
        }

        .overlay{
            background:rgba(0,0,0,0.6);
            padding:40px;
            border-radius:15px;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        footer{
            background:#212529;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:50px;
        }

    </style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="#">
            Movie Ticket Booking
        </a>

        <div>
            <a href="home.php" class="btn btn-light">Home</a>
            <a href="movies.php" class="btn btn-warning">Movies</a>
            <a href="login.php" class="btn btn-success">Admin Login</a>
        </div>

    </div>

</nav>

<!-- Hero Section -->

<div class="container mt-4">

    <div class="hero">

        <div class="overlay">

            <h1>Book Your Favorite Movie Tickets Online</h1>

            <p>
                Fast & Easy Online Movie Ticket Booking System
            </p>

        </div>

    </div>

</div>

<!-- Booking Form -->

<div class="container mt-5">

    <div class="row">

        <div class="col-md-7">

            <div class="card shadow p-4">

                <h2 class="text-danger mb-4">
                    Book Movie Ticket
                </h2>

<?php

if(isset($success)){
    echo "<div class='alert alert-success'>$success</div>";
}

if(isset($error)){
    echo "<div class='alert alert-danger'>$error</div>";
}

?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Customer Name
                        </label>

                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

    <label class="form-label">
        Select Theatre
    </label>

    <select name="theatre_name"
            class="form-control"
            required>

        <option value="">
            Choose Theatre
        </option>

        <option value="PVR Cinemas">
            PVR Cinemas
        </option>

        <option value="INOX">
            INOX
        </option>

        <option value="Cinepolis">
            Cinepolis
        </option>

        <option value="AGS Cinemas">
            AGS Cinemas
        </option>

        <option value="Sathyam Cinemas">
            Sathyam Cinemas
        </option>

    </select>

</div>

                    <div class="mb-3">

                        <label class="form-label">
                            Select Movie
                        </label>

                        <select name="movie_name"
                                class="form-control"
                                required>

                            <option value="">
                                Choose Movie
                            </option>

                            <option>
                                Leo
                            </option>

                            <option>
                                Vikram
                            </option>

                            <option>
                                Jailer
                            </option>

                            <option>
                                Master
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Show Time
                        </label>

                        <select name="show_time"
                                class="form-control"
                                required>

                            <option>
                                10:00 AM
                            </option>

                            <option>
                                2:00 PM
                            </option>

                            <option>
                                6:00 PM
                            </option>

                            <option>
                                10:00 PM
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Seat Number
                        </label>

                        <input type="text"
                               name="seat_number"
                               class="form-control"
                               placeholder="Example : A12"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Number of Tickets
                        </label>

                        <input type="number"
                               name="ticket_count"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            name="book_ticket"
                            class="btn btn-danger">

                        Book Ticket

                    </button>

                </form>

            </div>

        </div>

        <!-- Side Panel -->

        <div class="col-md-5">

            <div class="card shadow p-4">

                <h3 class="text-primary">
                    Available Movies
                </h3>

                <ul class="list-group mt-3">

                    <li class="list-group-item">
                        Leo
                    </li>

                    <li class="list-group-item">
                        Vikram
                    </li>

                    <li class="list-group-item">
                        Jailer
                    </li>

                    <li class="list-group-item">
                        Master
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<footer>

    <h5>
        © 2026 Movie Ticket Booking System
    </h5>

</footer>

</body>
</html>