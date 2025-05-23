<?php

session_start();
require_once "assets/database/dbconnect.php";

if (isset($_POST['submit'])) {
    $img = $_FILES['img'];
    $category = $_POST['category'];
    $book_name = $_POST['book_name'];
    $pages = $_POST['pages'];
    $fiscal_year = $_POST['fiscal_year'];
    $department = $_POST['department'];
    $published = $_POST['published'];

    $allow = array('jpg', 'jpeg', 'png');
    $extension = explode('.', $img['name']);
    $fileActExt = strtolower(end($extension));
    $fileNew = rand() . "." . $fileActExt;  // rand function create the rand number 
    $filePath = 'assets/uploads/thumbnail/' . $fileNew;

    if (in_array($fileActExt, $allow)) {
        if ($img['size'] > 0 && $img['error'] == 0) {
            if (move_uploaded_file($img['tmp_name'], $filePath)) {
                $sql = $conn->prepare("INSERT INTO ebook (img, category, book_name, pages, fiscal_year, department, published) 
                    VALUES(:img, :category, :book_name, :pages, :fiscal_year, :department, :published)");
                $sql->bindParam(":img", $fileNew);
                $sql->bindParam(":category", $category);
                $sql->bindParam(":book_name", $book_name);
                $sql->bindParam(":pages", $pages);
                $sql->bindParam(":fiscal_year", $fiscal_year);
                $sql->bindParam(":department", $department);
                $sql->bindParam(":published", $published);
                $sql->execute();

                if ($sql) {
                    $_SESSION['success'] = "Data has been inserted successfully. Check Here <a href='management.php'>Management System</a>";
                    header("location: add.php");
                } else {
                    $_SESSION['error'] = "Data has not been inserted successfully";
                    header("location: add.php");
                }
            }
        }
    }
}
?>