<?php
session_start();
require_once ('../assets/config/database.php');
if (isset ($_POST['sign-up'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $cPassword = $_POST['confirm_password'];
    $title = $_POST['title'];
    $surname = $_POST['surname'];
    $lastname = $_POST['lastname'];
    $confirmWORD = $_POST['confirmWORD'];
    $urole = 'admin';

    if (empty ($username)) {
        $_SESSION['error'] = "Please enter your username";
        header("Location: ../auth/sign-up.php");
        exit();
    } elseif (strlen($password) < 6) {
        $_SESSION['error'] = "Please enter a valid password (at least 6 characters)";
        header("Location: ../auth/sign-up.php");
        exit();
    } elseif ($password != $cPassword) {
        $_SESSION['error'] = "รหัสผ่านไม่ตรงกัน";
        header("Location: ../auth/sign-up.php");
        exit();

    } elseif ($_POST['confirmWORD'] !== "dataprocessing") {
        $_SESSION['error'] = "คำยืนยันไม่ถูกต้อง";
        header("Location: ../auth/sign-up.php");
        exit();
    } else {
        try {
            $checkUsername = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $checkUsername->execute([$username]);
            $userNameExists = $checkUsername->fetchColumn();

            if ($userNameExists) {
                $_SESSION['warning'] = "มีชื่อผู้ใช้อยู่แล้ว";
                header("Location: ../auth/sign-up.php");
            } else if (!isset ($_SESSION["error"])) {
                // Hash the password before storing it
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, password, title, surname, lastname, urole) VALUES (:username, :password, :title, :surname, :lastname, :urole)");

                $stmt->bindParam(":username", $username);
                $stmt->bindParam(":password", $passwordHash);
                $stmt->bindParam(":title", $title);
                $stmt->bindParam(":surname", $surname);
                $stmt->bindParam(":lastname", $lastname);
                $stmt->bindParam(":urole", $urole);
                $stmt->execute();
                $_SESSION["success"] = "สมัครสมาชิกเรียบร้อย";
                header("Location: ../auth/sign-up.php");
            } else {
                $_SESSION["error"] = "มีบางอย่างผิดพลาด";
                header("Location: ../auth/sign-up.php");
            }
        } catch (PDOException $e) {
            $_SESSION["error"] = 'Something went wrong';
            header("location: ../auth/sign-up.php");
        }
    }
}
?>