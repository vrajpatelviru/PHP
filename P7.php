<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
<form method="post">
<table border=1>
    <tr>
        <td>Enter number</td>
        <td>
            <input type='number' name='num1'>
        </td>
    </tr>
    <tr>
        <td>Enter number</td>
        <td>
            <input type='number' name='num2'>
        </td>
    </tr>
    <tr>
        <td>Enter number</td>
        <td>
            <input type='number' name='num3'>
        </td>
    </tr>
    <tr>
        <td collspan=2>
            <input type='submit' name='submit'>
        </td>
    </tr>
    <tr>
        <td collspan=2>
            <?php
                if(isset($_POST['submit'])){
                    $num1 = $_POST['num1'];
                    $num2 = $_POST['num2'];
                    $num3 = $_POST['num3'];
                    if(empty($_POST['num1'] && $_POST['num2'] && $_POST['num3'])){
                        echo 'enter number to all field';
                    }
                    if($num1>$num2 && $num1>$num3){
                        echo $num1.' is greater number';
                    }elseif($num2>$num1 && $num2>$num3){
                        echo $num2.' is greater number';
                    }else{
                        echo $num3.' is greater number';
                    }
                }
            ?>
        </td>
    </tr>
</table> 
</form>
</body>
</html>