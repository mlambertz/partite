<?php




$segx=0;
$seg2=2.1;
$seg1=2.1;


$squadraAValo ="squadra V p E";
$squadraBValo = "suqdra VP E";

if( $segx>0 and $segx<3){
	#regola 0 DEVI CAMBIARE IL CSS DEVE ESSERE ROSSO
	$StrValore  = "<span  class='evi7'>Segna X fisso !/ Sempre pareggio/REG0 </span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";



} elseif ( ($seg1>2.54 and $seg1<2.62) and ($segx>2.90 and $segx< 3.4) and ( $seg2>	2.8 and $seg2<3.1)){
	//regola1
	$StrValore  = "<span class='evi1'> Segna  No GOAL / esempio 1-0 / REG 1</span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";

} elseif ($seg2<=1.63) 
 {
 	#regola2
 	$StrValore  = "<span class='evi1'>Segna 2 /REG2 </span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
} elseif  (($seg1>1 and $seg1 <1.65 ) and $seg2>5) {
 	#regola3
	$StrValore  = "<span class='evi1'>Segna 1 + No Goal /REG 3 </span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
} elseif 

((($seg2>1 and $seg2 >=1.63 ) and $seg1>5) ) 
{ #regola4
	$StrValore  = "<span class='evi1'>Segna 2 Vincente +   No Goal /REG 4</span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
} 

 elseif (   ( $segx >3.05 and $segx<3.3) && ($seg2>2.50 and  $seg2<3.0  )  )
{#regola6
	$StrValore  = "<span class='evi1'>Regno del GOL GOL / REG 6 </span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
}


elseif ( ($seg1>2.55 and $seg1<2.63) and ($segx>2.90 and $segx< 3.4) and ( $seg2>	2.60 and $seg2<3))
{	#regola7

	$StrValore  = "<span class='evi1'>Segna Over2.5 / Segna  Goal /REG7 </span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";


}
 
 elseif ( $seg2 >=2.6 and $seg2 <= 3.8  and $seg1 >= 2.3  and $seg1 < 2.55 and $segx >2.00 )
 {	#regola8
	
	$StrValore = "<span class='evi1'> Segno GG / Segno Over 2.5 /REG8 </span>";
	$StrValoreDati = "<span class='evi1'> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;

}  elseif ($seg1 >= 1.9 and $seg2 <= 2.1 ) {
	
	#regola9
	$StrValore  = "<span class='evi2'>Segno  DC1/2 / reg9</span>";
	$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>"     ;

}  elseif ( ($seg2 >=2 and $seg2 <= 5)  and ($seg1 >= 2.60  and $seg1 < 3) and ($segNG>1.30 and $segNG<1.50) )
{	#regola10
	$StrValore = "<span class='evi1'> Segno GG / Segno Over 2.5 /REG10 </span>";
	$StrValoreDati = "<span class=''> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;
 } elseif ( $segGG<=1.63) {	#regola11
	$StrValore = "<span class='evi2'> Segno GG < 1.63 /REG11 </span>";

} 


echo $StrValore;

