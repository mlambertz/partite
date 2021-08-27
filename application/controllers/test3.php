<?php 



$x ="19.06. 06:00
Avispa Fukuoka
Kobe
-
19.06. 07:00
Sapporo
Oita
-
19.06. 11:00
Yokohama FC
Tokyo
-
19.06. 12:00
Hiroshima
Kashiwa
-
20.06. 10:00
Kashima
Vegalta Sendai
-
20.06. 12:00
Urawa
Shonan";

$k  = explode("\n", $x);
$z  =null ;
foreach ($k as  $value) {
	# code...
if (strlen( $value) > 0){
	$z .=  $value . "\n";
}
}
echo $z;

