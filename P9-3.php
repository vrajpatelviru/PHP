<?php
    function fact($n){
        $fact = 1; 
        $sum = 0;
        for($i = 1; $i <= $n;$i++){
            
            $fact = $fact*$i;
            $sum = $sum + $fact;
        }
        echo "Factorial of $n is= $fact ";
        echo " & sum = $sum";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method='post'>
        <table border=1>
            <tr>
                <td>Enter number:</td>
                <td>
                    <input type="number" name="num" >
                </td>
            </tr>
            <tr>
                <td colspan=2>
                    <input type="submit" name="submit">
                </td>
            </tr>
            <tr>
                <td colspan=2>
                    <?php
                        if(isset($_POST['submit'])){
                            if(empty($_POST['num'])){
                                echo 'enter number:';
                            }else{
                                $num = (int)$_POST['num'];
                                fact($num);
                            }
                        }
                    ?>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>