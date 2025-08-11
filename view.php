<?php

$conn = mysqli_connect("localhost", "root", "", "phptestdb");



if (isset($_GET['deleteId'])) {

    $deleteId = $_GET['deleteId'];
    $sql = "DELETE FROM students WHERE id = $deleteId";


    if ((mysqli_query($conn, $sql)) == TRUE) {
        header("Location: view.php");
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
            <div class="col-sm-1"></div>
            <div class="col-sm-10 pt-4 mt-4 border border-success">

                <h3 class="text-center p-2 m-2 bg-success text-white">User's Information</h3>
                <?php
                $sql = "SELECT * FROM students";
                $query = mysqli_query($conn, $sql);

                echo "<table class='table table-success'>  
                <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Action</th>
                </tr>
                ";
                while ($data = mysqli_fetch_assoc($query)) {

                    $id = $data["id"];
                    $firstname = $data['firstName'];
                    $lastname = $data['lastName'];
                    $email = $data['email'];

                    echo "<tr>
                    <td>$id</td>
                    <td>$firstname</td>
                    <td>$lastname</td>
                    <td>$email</td>
                    <td>
                    <span class='btn btn-success'><a class='text-white text-decoration-none' href='edit.php?id=$id'>Edit</a></span> 
                    <span class='btn btn-danger'><a class='text-white text-decoration-none' href='view.php?deleteId=$id'>Delete</a></span> 
                    </td>
                    </tr>";

                }
                echo "</table>";
                ?>
            </div>
            <div class="col-sm-1"></div>
        </div>
    </div>
</body>

</html>