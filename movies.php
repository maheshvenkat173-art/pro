<!DOCTYPE html>
<html>
<head>
    <title>Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body{
        background:linear-gradient(135deg,#ff0000 0%,#8b0000 100%);
        min-height:100vh
    }
        .container{background:rgba(255,255,255,0.95);border-radius:20px;padding:30px;margin-top:50px}
        .card{transition:0.3s;border-radius:15px;cursor:pointer}
        .card:hover{transform:translateY(-5px)}
        .btn-danger,.btn-primary{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border:none;border-radius:25px}
        .btn-danger:hover,.btn-primary:hover{transform:scale(1.05)}
        iframe{border-radius:10px}
        @media(max-width:768px){iframe{height:300px}}
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">🎬 Available Movies</h2>
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card p-3 text-center">
                <h4>Leo</h4>
                <a href="?movie=leo" class="btn btn-danger">Watch Glimpse</a>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-3 text-center">
                <h4>Vikram</h4>
                <a href="?movie=vikram" class="btn btn-danger">Watch Glimpse</a>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-3 text-center">
                <h4>Jailer</h4>
                <a href="?movie=jailer" class="btn btn-danger">Watch Glimpse</a>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-3 text-center">
                <h4>Master</h4>
                <a href="?movie=master" class="btn btn-danger">Watch Glimpse</a>
            </div>
        </div>
    </div>
    <?php
    if(isset($_GET['movie'])){
        $movie = $_GET['movie'];
        echo "<div class='mt-5 text-center'>";
        if($movie=="leo") echo '<iframe width="100%" height="500" src="https://www.youtube.com/embed/Po3jStA673E" allowfullscreen></iframe>';
        if($movie=="vikram") echo '<iframe width="100%" height="500" src="https://www.youtube.com/embed/OKBMCL-frPU" allowfullscreen></iframe>';
        if($movie=="jailer") echo '<iframe width="100%" height="500" src="https://www.youtube.com/embed/Y5BeWdODPqo" allowfullscreen></iframe>';
        if($movie=="master") echo '<iframe width="100%" height="500" src="https://www.youtube.com/embed/UTiXQcrLlv4" allowfullscreen></iframe>';
        echo "</div>";
    }
    ?>
    <div class="text-center mt-4">
        <a href="javascript:history.back()" class="btn btn-primary">Back to Movies</a>
    </div>
</div>
</body>
</html>