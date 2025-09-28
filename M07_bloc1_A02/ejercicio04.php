<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AR</title>
</head>
<body>

    <?php

    $Arr = array('pilota', 'casa', 'ordinador', 'plat', 'cadira');

    for($i = 0; $i < count($Arr); $i++){
        echo "<br/>" . $Arr[$i] . " " . "<br/>";

        $word = $Arr[$i];
        for($j = 0; $j < strlen($word); $j++){
            echo $word[$j] . " ";
        }

    }

   ?> 

</body>
</html>