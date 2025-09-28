<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Random Numbers</title>
</head>
<body>

    <?php
    
    $total = 0;
    for ($i = 1; $i <= 10 ; $i++){
        $num = rand(0,10);
        echo "The random number is : ".$num."<br/>";
        $total += $num;
    }
        echo "Total : ".$total."<br/>";
        echo "Mediu : ".$total / 10;

    ?>
    
</body>
</html>