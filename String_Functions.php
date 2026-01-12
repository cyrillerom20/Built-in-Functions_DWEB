<?php
//NAME: Romero, Cyrille Angel S.
//SECTION: WD-202

//this is case changing character
$mySchool = 'HOLY ANGEL UNIVERSITY';

//counting words and characters 
$myName = 'Cyrille Angel Romero';

$mySample = 'Welcome to Holy Angel University';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>
    <style>
    body {
        font-family: Tahoma, Arial, sans-serif;
        background-color:rgb(87, 120, 180);
        margin: 0;
        padding: 20px;
    }

    .wrapper {
        background-color:rgba(255, 255, 255, 0.57);
        border: 1px solid #999;
        padding: 20px;
        max-width: 1000px;
        margin: auto;
    }

    h1 {
    text-align: center;
    font-size: 26px;
    font-weight: 600;
    letter-spacing: 1px;
    color: #2c3e50;
    margin-bottom: 30px;
}

h2 {
    font-size: 17px;
    font-weight: 600;
    color: #34495e;
    background: linear-gradient(to right,rgb(155, 214, 196),rgb(155, 165, 211));
    padding: 8px 12px;
    border-radius: 6px;
    margin-top: 30px;
}

   table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 8px;
    overflow: hidden;
}

td {
    padding: 10px;
    font-size: 14px;
    border-bottom: 1px solid #ddd;
}

td:first-child {
    width: 40%;
    background-color: #f0f4f8;
    font-weight: 600;
    color: #2c3e50;
}

    footer {
        text-align: center;
        font-size: 12px;
        color: #333;
        margin-top: 20px;
    }
</style>
    </html>
    <body>

<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <td>Lowercase</td>
        <td><?php echo strtolower($mySchool); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?php echo strtoupper($mySchool); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?php echo ucwords(strtolower($mySchool)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <td>Number of Characters</td>
        <td><?php echo strlen($myName); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?php echo str_word_count($myName); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <td>Remove whitespaces from left</td>
        <td><?php echo ltrim($mySample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td><?php echo rtrim($mySample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespace from left and right</td>
        <td><?php echo trim($mySample); ?></td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?php echo str_replace("Holy Angel University", "HAU", trim($mySample)); ?></td>
    </tr>
    <tr>
        <td>String ireplace</td>
        <td><?php echo str_ireplace("welcome", "Hello", trim($mySample)); ?></td>
    </tr>
    <tr>
        <td>String Repeat</td>
        <td><?php echo str_repeat("HAU ", 3); ?></td>
    </tr>
</table>

<h2>Other Built-in Functions</h2>
<table>
    <tr>
        <td>Substring</td>
        <td><?php echo substr($mySchool, 0, 10); ?></td>
    </tr>
    <tr>
        <td>String Position</td>
        <td><?php echo strpos($mySchool, "ANGEL"); ?></td>
    </tr>
    <tr>
        <td>String Length</td>
        <td><?php echo strlen($mySchool); ?></td>
    </tr>
    <tr>
        <td>Reverse String</td>
        <td><?php echo strrev($mySchool); ?></td>
    </tr>
     <tr>
        <td>Substring Count</td>
        <td><?php echo substr_count($mySchool, "L"); ?></td>
    </tr>
    <tr>
        <td>Shuffle String</td>
        <td><?php echo str_shuffle($mySchool); ?></td>
    </tr>
    <tr>
        <td>Convert to Lowercase</td>
        <td><?php echo strtolower($mySchool); ?></td>
    </tr>
    <tr>
        <td>Capitalize First Letter</td>
        <td><?php echo ucfirst(strtolower($mySchool)); ?></td>
    </tr>
    <tr>
        <td>Pad String</td>
        <td><?php echo str_pad("HAU", 10, "*"); ?></td>
    </tr>
</table>

</body>
</html>





