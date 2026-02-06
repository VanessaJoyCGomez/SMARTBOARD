<?php

session_start();
if(!isset($_SESSION['email'])) {
    header("location: index.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="home-page">
    <div class="box">
        <h1> Welcome, <span><?= $_SESSION['name']; ?></span></h1>
        <p> Welcome to the homepage, testpage :> </P>
        <button onclick="window.location.href='logout.php'">Logout</button>
</body>
</html>