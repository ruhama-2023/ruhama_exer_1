<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first IP2 EXER RUHAMA</title>
</head>
<body>
  <?php
    echo "<h1> web programming involves the following tools</h1>";
    echo"<ul>
    <li>static html</li>
    <li>client side scripting</li>
    <li>server side scripting</li>
    </ul><br/>";

    echo'<h2>can you say, <span style="color:red;">"Peace for Ethiopia"</span>, please</h2>';

    $lil="this is information technology department";
    echo $lil."<br/>";
    $upp=strtoupper($lil);
    echo"<br/>";
    echo "<span style='color:red;'>$upp</span>";
    echo"<br>";
    $length=strlen($lil);
    echo"<br>";

    echo 'the number of character from the above text is <span style="color:red;">'.$length.' </span><br/>';
    

    $salary=3200456;
    $format=number_format($salary,2);
    echo"<br/>";
    echo'in commericial bank of ethiopia , i have <span style="color:red;">'.$format.'</span> birr deposited.<br/>';

    $gravity=9.8;
    $val=10;
    echo"<h3>$gravity ms<sup>2</sup>&asymp;<b style='color:red;'>$val ms<sup>2</sup></b></h3>";

    $x=7;
    $y=4;
    echo"<h4>before swap X=$x and Y=$y,";
    $temp=$x;
    $x=$y;
    $y=$temp;
    echo"after swap <b style='color:red;'>X=$x and Y=$y</b></h4>";
    echo "<br>";

  echo "<pre><font color='red'>";

  $top_len = 11;
  $height = 7;
  $space_between = 6;

  echo str_repeat("=", $top_len) . str_repeat(" ", $space_between) . str_repeat("=", $top_len) . "\n";

  for ($r = 1; $r <= $height - 2; $r++) {
    $left_i = intdiv($top_len - 3, 2);
    $i_line = str_repeat(" ", $left_i) . "|||" . str_repeat(" ", $top_len - $left_i - 3);

    $left_t = intdiv($top_len - 3, 2);
    $t_line = str_repeat(" ", $left_t) . "|||" . str_repeat(" ", $top_len - $left_t - 3);

    echo $i_line . str_repeat(" ", $space_between) . $t_line . "\n";
  }

  echo str_repeat("=", $top_len) . str_repeat(" ", $space_between) . str_repeat(" ", $top_len) . "\n";
  echo "</pre>";

    
    

    





         
    


?>




</body>
</html>
