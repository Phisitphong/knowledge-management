<?php

session_start();

include_once ('../assets/database/dbconnect.php');
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $book_name = $_POST['book_name'];
    $pages = $_POST['pages'];
    $category = $_POST['category'];
    $department = $_POST['department'];
    $fiscal_year = $_POST['fiscal_year'];
    $published = $_POST['published'];
    $img = $_FILES['img'];

    $img2 = $_POST['img2'];
    $upload = $_FILES['img']['name'];

    if ($upload != '') {
        $allow = array('jpg', 'jpeg', 'png');
        $extension = explode('.', $img['name']);
        $fileActExt = strtolower(end($extension));
        $fileNew = rand() . "." . $fileActExt;  // rand function create the rand number 
        $filePath = '../assets/uploads/thumbnail/' . $fileNew;

        if (in_array($fileActExt, $allow)) {
            if ($img['size'] > 0 && $img['error'] == 0) {
                move_uploaded_file($img['tmp_name'], $filePath);
            }
        }

    } else {
        $fileNew = $img2;
    }

    $sql = $conn->prepare("UPDATE ebook SET book_name = :book_name, pages = :pages, category = :category, department = :department, fiscal_year = :fiscal_year, published = :published, 
    img = :img WHERE id = :id");
    $sql->bindParam(":id", $id);
    $sql->bindParam(":book_name", $book_name);
    $sql->bindParam(":pages", $pages);
    $sql->bindParam(":category", $category);
    $sql->bindParam(":department", $department);
    $sql->bindParam(":fiscal_year", $fiscal_year);
    $sql->bindParam(":published", $published);
    $sql->bindParam(":img", $fileNew);
    $sql->execute();

    if ($sql) {
        $_SESSION['success'] = "Data has been updated successfully";
        header("location: dashboard.php");
    } else {
        $_SESSION['error'] = "Data has not been updated successfully";
        header("location: dashboard.php");
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขรายละเอียด</title>
    <link href="../assets/logo/sarabun-navy.png" rel="shortcut icon" type="image/x-icon" />
    <link rel="stylesheet" href="../assets/font-awesome/css/all.css">
    <link rel="stylesheet" href="../assets/css/editData.css">
</head>

<body>
    <section style="min-height: 100vh;">
        <div class="container">
            <div class="header">
                <img src="assets/logo/sarabun-navy.png" alt="" height="45px" />
                <span id="B">แก้ไขรายละเอียด</span>
            </div>
            <hr>
            <form action="editData.php" method="post" enctype="multipart/form-data">
                <?php
                if (isset($_GET['id'])) {
                    $id = $_GET['id'];
                    $stmt = $conn->query("SELECT * FROM ebook WHERE id = $id");
                    $stmt->execute();
                    $data = $stmt->fetch();
                }
                ?>
                <div class="content01">
                    <div class="input">
                        <div class="img">
                            <div class="imgInput">
                                <img src="../assets/uploads/thumbnail/<?php echo $data['img']; ?>" class="previewImg"
                                    id="previewImg">
                            </div>
                        </div>
                        <input type="file" id="imgInput" name="img" accept="image/jpeg, image/png">
                    </div>
                    <div class="col">
                        <div class="input">
                            <input type="text" hidden value="<?php echo $data['id']; ?>" required name="id">
                            <label for="book_name" class="col-form-label">ชื่อหนังสือ</label>
                            <input type="text" value="<?php echo $data['book_name']; ?>" required name="book_name">
                            <input type="hidden" value="<?php echo $data['img']; ?>" required name="img2">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input">
                            <label>จำนวนหน้า</label>
                            <input type="number" value="<?php echo $data['pages']; ?>" required name="pages">
                        </div>
                        <div class="input">
                            <label>หมวดหมู่</label>
                            <?php
                            if ($data["category"] === 'สารบรรณ') {
                                echo "<select name='category' id=''>
                            <option value='สารบรรณ' selected>สารบรรณ</option>
                            <option value='งานพิมพ์'>งานพิมพ์</option>
                            <option value='งานศึกษา'>งานศึกษา</option>
                            </select>";
                            } elseif ($data["category"] === 'งานพิมพ์') {
                                echo "<select name='category' id=''>
                            <option value='สารบรรณ'>สารบรรณ</option>
                            <option value='งานพิมพ์'selected>งานพิมพ์</option>
                            <option value='งานศึกษา'>งานศึกษา</option>
                            </select>";
                            } elseif ($data["category"] === 'งานศึกษา') {
                                echo "<select name='category' id=''>
                            <option value='สารบรรณ'>สารบรรณ</option>
                            <option value='2'>งานพิมพ์</option>
                            <option value='งานศึกษา'selected>งานศึกษา</option>
                            </select>";
                            }
                            ?>
                        </div>
                        <div class="input">
                            <label>สังกัด</label>
                            <?php
                            if ($data["department"] === 'กองสารบรรณ') {
                                echo "<select name='department' id=''>
                            <option value='กองสารบรรณ' selected>กองสารบรรณ</option>
                            <option value='กองโรงพิมพ์'>กองโรงพิมพ์</option>
                            <option value='โรงเรียนสารบรรณ'>โรงเรียนสารบรรณ</option>
                            <option value='กองแผนและโครงการ'>กองแผนและโครงการ</option>
                            <option value='แผนกธุรการ'>แผนกธุรการ</option>
                            </select>";
                            } elseif ($data["department"] === 'กองโรงพิมพ์') {
                                echo "<select name='department' id=''>
                            <option value='กองสารบรรณ' >กองสารบรรณ</option>
                            <option value='กองโรงพิมพ์' selected>กองโรงพิมพ์</option>
                            <option value='โรงเรียนสารบรรณ'>โรงเรียนสารบรรณ</option>
                            <option value='กองแผนและโครงการ'>กองแผนและโครงการ</option>
                            <option value='แผนกธุรการ'>แผนกธุรการ</option>
                            </select>";
                            } elseif ($data["department"] === 'โรงเรียนสารบรรณ') {
                                echo "<select name='department' id=''>
                            <option value='กองสารบรรณ' >กองสารบรรณ</option>
                            <option value='กองโรงพิมพ์' >กองโรงพิมพ์</option>
                            <option value='โรงเรียนสารบรรณ' selected>โรงเรียนสารบรรณ</option>
                            <option value='กองแผนและโครงการ'>กองแผนและโครงการ</option>
                            <option value='แผนกธุรการ'>แผนกธุรการ</option>
                            </select>";
                            } elseif ($data["department"] === 'กองแผนและโครงการ') {
                                echo "<select name='department' id=''>
                            <option value='กองสารบรรณ' >กองสารบรรณ</option>
                            <option value='กองโรงพิมพ์' >กองโรงพิมพ์</option>
                            <option value='โรงเรียนสารบรรณ' >โรงเรียนสารบรรณ</option>
                            <option value='กองแผนและโครงการ' selected>กองแผนและโครงการ</option>
                            <option value='แผนกธุรการ'>แผนกธุรการ</option>
                            </select>";
                            } elseif ($data["department"] === 'แผนกธุรการ') {
                                echo "<select name='department' id=''>
                            <option value='กองสารบรรณ' >กองสารบรรณ</option>
                            <option value='กองโรงพิมพ์' >กองโรงพิมพ์</option>
                            <option value='โรงเรียนสารบรรณ' >โรงเรียนสารบรรณ</option>
                            <option value='กองแผนและโครงการ' >กองแผนและโครงการ</option>
                            <option value='แผนกธุรการ' selected>แผนกธุรการ</option>
                            </select>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input">
                            <label for="book_name" class="col-form-label">ปีงบประมาณ</label>
                            <input type="text" value="<?php echo $data['fiscal_year']; ?>" required name="fiscal_year">
                        </div>
                        <div class="input">
                            <label for="published" class="col-form-label">วันที่เผยแพร่</label>
                            <input type="date" value="<?php echo $data['published']; ?>" required name="published">
                        </div>
                    </div>
                </div>
                <div class="btn-section">
                    <button type="button" onclick="location.href='dashboard.php'" class="btn-cancel">
                        <i class="fa-solid fa-ban"></i>
                        <span>ยกเลิก</span>
                    </button>
                    <button type="submit" name="update" class="btn-update">
                        <i class="fa-regular fa-pen-to-square"></i>
                        <span>อัพเดท</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        let imgInput = document.getElementById('imgInput');
        let previewImg = document.getElementById('previewImg');

        imgInput.onchange = evt => {
            const [file] = imgInput.files;
            if (file) {
                previewImg.src = URL.createObjectURL(file)
            }
        }
    </script>
</body>

</html>