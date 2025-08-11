<?php

$conn = mysqli_connect("localhost", "root", "", "phptestdb");

if (isset($_GET['id'])) {

    $getid = $_GET['id'];
    $sql = "SELECT * FROM students WHERE id = $getid";
    $query = mysqli_query($conn, $sql);

    $data = mysqli_fetch_assoc($query);

    $id = $data["id"];
    $firstname = $data["firstName"];
    $lastname = $data["lastName"];
    $email = $data["email"];

}

if (isset($_POST["edit"])) {
    $id = $_POST["id"];
    $firstname = $_POST["first-name"];
    $lastname = $_POST["last-name"];
    $email = $_POST["email"];

    $sql1 = "UPDATE students SET firstName = '$firstname', lastName = '$lastname', email = '$email' WHERE id = $id";

    if (mysqli_query($conn, $sql1) == TRUE) {
        echo "Data updated successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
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
                <form action="<?php $_SERVER["PHP_SELF"] ?>" method="POST">
                    First Name: <br> <input type="text" value="<?php echo $firstname ?>" name="first-name"
                        required><br><br>
                    Last Name: <br> <input type="text" value="<?php echo $lastname ?>" name="last-name"
                        required><br><br>
                    Email: <br> <input type="text" value="<?php echo $email ?>" name="email" required><br><br>
                    <input type="text" value="<?php echo $id ?>" name="id" hidden>
                    <input class="btn btn-success" type="submit" value="Edit" name="edit" required>

                </form>
            </div>
            <div class="col-sm-3"></div>
        </div>
    </div>
</body>

</html>