<?php
include 'visitor/database/connection.php';

$hero = mysqli_query($conn, "SELECT * FROM about_section ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($hero);
