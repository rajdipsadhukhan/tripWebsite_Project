<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php tutorial</title>
</head>
<body>
    <div class="container">
        This is my 1st php website
    <?php
        echo "Hello world this is printed using php";
    ?>
    <?php 
        echo "Hello again";
        $variable1 = 1;
        $variable2 = 2;
        echo $variable1;
        echo $variable2;
        echo $variable2 + $variable1;
        // operators in php
        //     arithmetic operators
        echo "<br>";
        echo "The value of variable1 + variable2 is: ";
        echo $variable2 + $variable1;
        echo "<br>";
        //     assignment operators
        $newVar = $variable2;
        echo "The value of new variable is: ";
        echo $newVar;
        //     comparision operators
        echo "<br>";
        echo var_dump(5>10);
        //     increment/decrement operators
        echo "<br>";
        $variable2++;
        $variable1--;
        echo $variable1;
        echo "<br>";
        echo $variable2;
        echo "<br>";
        
        //     logical operators
        $myVar = (true and true);
        echo var_dump($myVar);

        echo "<br>";
        
        $myVar = (false or false);
        echo var_dump($myVar);

        echo "<br>";
        
        $myVar = (true xor true);
        echo var_dump($myVar);

        // datatypes in php
        //     1.String
        //     2.Integer
        //     3.Float
        //     4.Boolean
        //     5.Array
        //     6.Object
        

    ?>
    </div>
</body>
</html>