<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #74ebd5, #9face6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card{
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .result{
            font-size: 2rem;
            font-weight: bold;
            color: #198754;
        }
    </style>
</head>
<body>

<?php
$p_price = $_POST["p_price"];
$total = $p_price * 1000;
?>

<div class="card p-4 text-center" style="width: 450px;">
    <h2 class="mb-4 text-primary">💧 ผลการแปลงหน่วย</h2>

    <p class="fs-5">
        ลูกบาศก์เมตรที่กรอก :
        <strong><?php echo number_format($p_price, 2); ?></strong>
    </p>

    <hr>

    <p class="result">
        <?php echo number_format($total, 2); ?> ลิตร
    </p>

    <a href="index.php" class="btn btn-primary mt-3">
        ⬅ กลับหน้าแรก
    </a>
</div>

</body>
</html>