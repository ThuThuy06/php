<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3</title>
    <style>
        body {
            margin-left: 35%;
        }
        table {
           border: 2px solid black;
           border-collapse: collapse;
           width: 400px;
        }
        td {
            border: 2px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
<?php 
    $So = '';
    $chu = '';
    if (isset($_POST["So"])){
        $So = trim($_POST["So"]);
        if ($So === '' || !is_numeric($So) || $So < 0 || $So > 9 || strpos($So, '.') !== false) {
            $chu = "Không Hợp Lệ";
        } else {
            switch ((int)$So){
                case 0: $chu = "Không"; break;
                case 1: $chu = "Một"; break;
                case 2: $chu = "Hai"; break;
                case 3: $chu = "Ba"; break;
                case 4: $chu = "Bốn"; break;
                case 5: $chu = "Năm"; break;
                case 6: $chu = "Sáu"; break;
                case 7: $chu = "Bảy"; break;
                case 8: $chu = "Tám"; break;
                case 9: $chu = "Chín"; break;
                default: $chu = "Không Hợp Lệ";
            }
        }
    }
?>

    <form action="bai3.php" method="post">
        <table>
            <tr>
                <td colspan="3">Đọc Số</td>
            </tr>
            <tr>
                <td>Nhập Số (0-9)</td>
                <td rowspan="2">
                    <input type="submit" value="Submit">
                </td>
                <td>Bằng Chữ</td>
            </tr>
            <tr>
                <td>
                    <input type="text" name="So" size="10" maxlength="2" value="<?php echo htmlspecialchars($So); ?>">
                </td>
                <td>
                    <label><?php echo $chu; ?></label>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
