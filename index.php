<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณแปลงหน่วย</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: "Sarabun", sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#4facfe,#00f2fe);
        }

        .container{
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
            width:400px;
            text-align:center;
        }

        h1{
            color:#333;
            margin-bottom:10px;
            font-size:24px;
        }

        .subtitle{
            color:#666;
            margin-bottom:25px;
        }

        label{
            display:block;
            margin-bottom:10px;
            font-weight:bold;
            color:#444;
        }

        input[type="number"]{
            width:100%;
            padding:12px;
            border:2px solid #ddd;
            border-radius:10px;
            font-size:16px;
            margin-bottom:20px;
            outline:none;
        }

        input[type="number"]:focus{
            border-color:#4facfe;
        }

        input[type="submit"]{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            background:#4facfe;
            color:white;
            font-size:18px;
            cursor:pointer;
            transition:0.3s;
        }

        input[type="submit"]:hover{
            background:#008cff;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>📘 งานที่ 2</h1>
        <p class="subtitle">กรวิชญ์ ผสมทรัพย์ BIT 2/3 เลขที่ 32</p>

        <form action="result.php" method="post">

            <label>💧 ใส่ค่าลูกบาศก์เมตร</label>

            <input type="number"
                   name="p_price"
                   step="0.01"
                   placeholder="กรอกจำนวนลูกบาศก์เมตร"
                   required>

            <input type="submit" value="🧮 คำนวณ">

        </form>
    </div>

</body>
</html>