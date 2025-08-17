<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php tutorial 2</title>
    <style>
        *{
            margin:0;
            padding: 0;
            box-sizing:border-box;
        }
        .container{
            max-width:80%;
            background-color:rgb(220, 89, 89);
            margin:auto;
            padding:23px;

        }
        h1{
            color:white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Let's learn about PHP</h1>
        This is a container
        <br>
        <?php
            $age = 34;
            if($age>18){
                echo "You can drive";
            }
            else{
                echo "You cannot drive";
            }
        echo "<br>";
        $languages = array("python","java","php","Javascript");
        echo $languages[0];
        $n = 0;
        while ($n < count($languages)) {
            echo $languages[$n];
            echo "<br>";
            $n++;

        }
        echo "<br>";
        $a=0;
        while ($a <= 10) {
            echo $a;
            $a++;
        }
        echo "<br>";
        for ($i=0; $i < 10; $i++) { 
            
            echo $i;
            echo " ";
        }
        echo "<br>";
        foreach ($languages as $value) {
            echo $value;
            echo "<br>";
            
        }
         echo "<br>";

        // functions
        function print5(){
            echo "FIVE";
        }
        print5();
            ?>
    </div>
</body>
</html>
