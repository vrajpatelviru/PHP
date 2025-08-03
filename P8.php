<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method='POST'>
        <table border=1>
            <tr>
                <td>Enter number 1:</td>
                <td><input type='number' name='num1'></td>
            </tr>
            <tr>
                <td>Enter number 2:</td>
                <td><input type='number' name='num2'></td>
            </tr>
            <tr>
                <td colspan=2>
                    <center><select name="opt">
                        <option value="+">+</option>
                        <option value="-">-</option>
                        <option value="*">*</option>
                        <option value="/">/</option>
                    </select></center>
                </td>
            </tr>
            <tr>
                <td colspan=2 >
                    <input type='submit' name='submit'>
                </td>
            </tr>
            <tr>
                <td colspan=2>
                    <?php
                        if(isset($_POST['submit'])){
                            if(empty($_POST['num1'] || $_POST['num2'])){
                                echo 'Enter number';
                            }else{
                                $num1 = (int)$_POST['num1'];
                                $num2 = (int)$_POST['num2'];
                                $opt = $_POST['opt'];
                            
                                switch($opt){
                                    case '+':
                                        echo ($num1+$num2);
                                        break;
                                    case '-':
                                        echo ($num1-$num2);
                                        break;
                                    case '*':
                                        echo ($num1*$num2);
                                        break;
                                    case '/':
                                        echo ($num1/$num2);
                                        break;
                                    default:
                                        echo 'invalid operator';
                                }
                            }
                        }
                    ?>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>