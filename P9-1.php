<?php
    function fibo($n){
        $n1 = 0;
        $n2 = 1;
        echo "Fibonacci Series up to $n terms: <br>";
        
        for($i = 0; $i < $n; $i++){
            echo $n1;
            if ($i < $n - 1) echo ", ";
            $nxt = $n1 + $n2;
            $n1 = $n2;
            $n2 = $nxt;
        }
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
    <form method="post">
        <table border=1>
            <tr>
                <td>Enter number</td>
                <td>
                    <input type="number" name ="num">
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
                                echo 'enter the number';
                            }
                            else{
                                $num = (int)$_POST['num'];
                                fibo($num);
                            }
                        }
                    ?>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>