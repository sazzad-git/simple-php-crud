<?php

$conn = mysqli_connect("localhost", "root", "", "phptestdb");

if (isset($_POST['submit'])) {
    $firstname = $_POST['first-name'];
    $lastname = $_POST['last-name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students(firstName, lastName, email) VALUES ('$firstname', '$lastname', '$email')";

    if (mysqli_query($conn, $sql) === TRUE) {
        header("Location: insert.php");
        // echo "Data inserted successfully";
    } else {
        echo "Not inserted: " . mysqli_error($conn);
    }

}

?>

<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-3"></div>
            <div class="col-sm-6 pt-4 mt-4 border border-success">
                <h3>Registration From</h3>
                <form action="insert.php" method="POST">
                    First Name: <br> <input type="text" name="first-name" required><br><br>
                    Last Name: <br> <input type="text" name="last-name" required><br><br>
                    Email: <br> <input type="text" name="email" required><br><br>
                    <input class="btn btn-success" type="submit" value="Insert" name="submit" required>

                </form>
            </div>
            <div class="col-sm-3"></div>
        </div>
    </div>
</body>

</html>