<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giải phương trình bậc 1</title>
</head>
<body>
    <?php
    if (isset($_POST["a"]) && isset($_POST["b"])) {
        $a = $_POST["a"];
        $b = $_POST["b"];
        if ($a == 0) {
            if ($b == 0) {
                $nghiem = "Phương trình có vô số nghiệm";
            } else {
                $nghiem = "Phương trình vô nghiệm";
            }
        } else {
            $x = -($b / $a);
            $x = round($x, 2);
            $nghiem = "x = $x";
        }
    }
    ?>
    <form action="bai2.php" method="post">
        <table width="650" border="1" align="center" cellpadding="8">
            <tr>
                <td colspan="3" bgcolor="#336699" align="center" style="color:white; font-weight:bold;">
                    Giải phương trình bậc 1
                </td>
            </tr>
            <tr>
                <td width="120">Phương trình</td>
                <td width="250">
                    <input type="text" name="a" value="<?php if (isset($a)) echo $a; ?>" /> X +
                </td>
                <td width="352">
                    <input type="text" name="b" value="<?php if (isset($b)) echo $b; ?>" /> = 0
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    Nghiệm:
                    <input type="text" name="kq" value="<?php if (isset($nghiem)) echo $nghiem; ?>" readonly/>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <input type="submit" name="chao" value="Xuất" />
                </td>
            </tr>
        </table>
    </form>
</body>
</html>