<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
        table {
            margin: auto;
            border: 1px solid black;
            padding: 20px;
            background-color: #f2f2f2;
            text-align: center;
        }
        input[type=submit] {
            background-color: brown;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 40px;
        }
    </style>
</head>
<body>
    <form action="bai6.php" method="post">
        <table>
            <tr>
                <td>
                    <h2>NHẬP VÀ TÍNH TRÊN DÃY SỐ</h2>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="dayso">Nhập dãy số:</label>
                    <input type="text" name="nhapdayso" id="nhapdayso" value="<?php if(isset($_POST['nhapdayso'])) echo $_POST['nhapdayso']; ?>">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Tổng dãy số" name="tongdayso">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="Tổng dãy số">Tổng dãy số:</label>
                    <input type="text" name="ketqua" id="ketqua" value="<?php
                    if (isset($_POST['tongdayso'])) {
                        $dayso = $_POST['nhapdayso'];
                        $tong = 0;
                        $dayso = explode(",", $dayso);
                        foreach ($dayso as $so) {
                            $so = trim($so);
                            if (is_numeric($so)) { 
                                $tong += (float)$so; // ép kiểu về float
                            }
                        }
                        echo $tong;
                    }
                    ?>">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>