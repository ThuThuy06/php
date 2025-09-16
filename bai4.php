<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4</title>
</head>
<style>
    body {
        width: auto;
        height: 100%;
        justify-items: center;
    }
    table, tr, td {
        border: 2px solid black;
        border-collapse: collapse;
    }
</style>
<body>
<?php 
    $soBatDau = $soKetThuc = $tong = $tich = $chan = $le = "";
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $soBatDau = isset($_POST["soBatDau"]) ? $_POST["soBatDau"] : "";
        $soKetThuc = isset($_POST["soKetThuc"]) ? $_POST["soKetThuc"] : "";

        if (is_numeric($soBatDau) && is_numeric($soKetThuc)) {
            $soBatDau = (int)$soBatDau;
            $soKetThuc = (int)$soKetThuc;

            if ($soBatDau <= $soKetThuc) {
                $tong = 0;
                $tich = 1;
                $chan = 0;
                $le = 0;

                for ($i = $soBatDau; $i <= $soKetThuc; $i++){
                    $tong += $i;
                    $tich *= $i;
                }

                for ($i = $soBatDau; $i <= $soKetThuc; $i++){
                    if ($i % 2 == 0){
                        $chan += $i;
                    } else {
                        $le += $i;
                    }
                }
            } else {
                $error = "Số bắt đầu phải nhỏ hơn hoặc bằng số kết thúc.";
                $tong = $tich = $chan = $le = "";
            }
        } else {
            $error = "Vui lòng nhập số hợp lệ.";
            $tong = $tich = $chan = $le = "";
        }
    }
?>

    <form action="bai4.php" method="post">
        <table border="1">
            <tr>
                <td></td>
                <td>Số Bắt Đầu: </td>
                <td>
                    <input type="text" name="soBatDau" value="<?php echo htmlspecialchars($soBatDau); ?>">
                </td>
                <td>Số Kết Thúc: </td>
                <td>
                    <input type="text" name="soKetThuc" value="<?php echo htmlspecialchars($soKetThuc); ?>">
                </td>
            </tr>
            <tr>
                <td colspan="5" style="color:red;"><?php echo $error; ?></td>
            </tr>
            <tr>
                <td>Tổng Các Số:</td>
                <td colspan="4">
                    <input type="text" name="tong" value="<?php echo $tong ?>" readonly>
                </td>
            </tr>
            <tr>
                <td>Tích Các Số</td>
                <td colspan="4">
                    <input type="text" name="tich" value="<?php echo $tich ?>" readonly>
                </td>
            </tr>
            <tr>
                <td>Tổng Các Số Chẵn</td>
                <td colspan="4">
                    <input type="text" name="chan" value="<?php echo $chan ?>" readonly>
                </td>
            </tr>
            <tr>
                <td>Tổng Các Số Lẻ</td>
                <td colspan="4">
                    <input type="text" name="le" value="<?php echo $le ?>" readonly>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    <input type="submit" value="Tính Toán">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>