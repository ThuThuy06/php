<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
        margin-left: 40%;
    }
    </style>
</head>
<body>
    <?php
        if (isset($_POST["Ten"])) {
            $ten = $_POST["Ten"];
            $xuat_ten = "Chào bạn " . $ten;
        }
    ?>
    <form action="bai1.php" method="post">
    <table width="271" border="1">
        <tr>
            <td colspan="2" bgcolor="#336699" align="center"><strong>In lời chào</strong></td>
        </tr>
        <tr>
            <td width="91">Họ và tên:</td>
            <td width="164">
                <input type="text" name="Ten" id="chao1" value="<?php if (isset($ten)) echo $ten; ?>"/>
            </td>
        </tr>
        <tr>
            <td colspan="2">
<?php if (isset($xuat_ten)) echo $xuat_ten; ?>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center" valign="middle"><input type="submit" name="chao" id="chao" value="Xuất" /></td>
        </tr>
    </table>
    </form>
</body>
</html>