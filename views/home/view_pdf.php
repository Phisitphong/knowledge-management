<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>

<body>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>

    <iframe src="/assets/uploads/pdf/<?= urlencode($file_name) ?>" width="100%" height="800px" style="border:none;">
        PDF ไม่รองรับในเบราว์เซอร์ของคุณ
    </iframe>
</body>

</html>