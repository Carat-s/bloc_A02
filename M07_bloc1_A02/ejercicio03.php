<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Random Numbers</title>
</head>
<body>

    <?php

    $countP = 0;
    $countIm = 0;
    echo "Los numeros de random :<br/>";
    for ($i = 1; $i <= 100 ; $i++){
        $num = rand(0,10);
        echo $num." ";

        if($num % 2 == 0){
            $countP ++; 
        }else{
            $countIm ++ ; 
        }
    }

    echo "<br/>Pares tienen : " . $countP ."<br/>";
    echo "Impares tienen : " . $countIm ."<br/>";
    
    ?>
    
</body>
</html>