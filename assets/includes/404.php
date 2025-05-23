<?php 


require_once "./assets/config/config.php";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404</title>
    <link href="<?php echo BASE_URL; ?>/assets/icons/sarabun-navy.png" rel="shortcut icon" type="image/x-icon" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/styles/global.css">

    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            height: 95vh;
            margin: 0;
            background-color: #f0f0f0;
        }

        img {
            width: 100px;
            height: auto;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.5rem;
            color: #333;
        }

        .btn_home {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: .9rem;
            text-decoration: none;

            &:hover {
                background-color: #0069d9;
            }
        }
    </style>
</head>

<body>
    <img src="<?php echo BASE_URL; ?>/assets/icons/sarabun-navy.png" alt="Logo">
    <p class="bold">404 - ไม่พบหน้า</p>
    <a class="btn_home" href="/">กลับหน้าหลัก</a>
</body>

</html>