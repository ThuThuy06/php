<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 5</title>
</head>
<style>
    body{
        width: 100%;
        height: auto;
        justify-items: center;
    }
    table{
        border: 2px solid black;
        border-collapse: collapse;
        width: 750px;
        height: 120px;

    }
    tr,td {
        border: 2px solid black;
    }
</style>
<body>
<?php
    $xuat = ""; 
    if (isset($_POST["a"]) && isset($_POST["b"]) && isset($_POST["c"])){
        $a = $_POST["a"];
        $b = $_POST["b"];
        $c = $_POST["c"]; 
        $denTa = ($b*$b) - (4*$a*$c);
        if ($a == 0){
            $xuat = "Phương Trình Bậc 2 Thì a Phải Khác Không!";
        } else {

            if ($denTa < 0){
                $xuat = "Phương Trình Vô Nghiệm";
            }

            if ($denTa == 0) {
                $nghiem1 = -$b/(2*$a);
                $xuat = "Phương Trình Có Nghiệm Kép: x1 = x2 =  $nghiem1";
            }

            if ($denTa > 0) {
                $nghiem1 = (-$b + sqrt($denTa))/ (2 * $a);
                $nghiem2 = (-$b - sqrt($denTa))/ (2 * $a);
                $xuat = "x1 = $nghiem1 \t x2 =  $nghiem2";
            }
        }
    }
?>

    <form action="bai5.php" method="post">
        <table border="1">
            <tr>
                <td colspan="7" style="background-color: cornflowerblue;"><strong>Giải Phương Trình Bậc 2</strong></td>
            </tr>
            <tr>
                <td>Phương Trình</td>
                <td>
                    <input type="text" name="a" value="<?php echo isset($a) ? $a : '';?>">
                </td>
                <td>X^2 + </td>
                <td><input type="text" name="b" value="<?php echo isset($b) ? $b : '';?>">
                </td>
                <td>X + </td>
                <td>
                    <input type="text" name="c" value="<?php echo isset($c) ? $c : ''; ?>">
                </td>
                <td>= 0</td>
            </tr>
            <tr>
                <td>Nghiệm</td>
                <td colspan="6">
                    <input type="text" name="xuat" value="<?php echo $xuat ?>" size="60">
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center;">
                    <input type="submit" name="" value="Xuất">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>