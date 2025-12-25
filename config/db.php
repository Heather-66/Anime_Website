<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "anime");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
