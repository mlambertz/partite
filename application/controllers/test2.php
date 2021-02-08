<?php
# Hiroshima - Yokohama FC  G:21/V:9/Sc:9 - G:24/V:7/Sc:16
# barcellona  G:19/V:11/Sc:4


#betis  20/V:8/Sc:9

$aNome="Barcellona";
$aGiocate 	= 19 ;
$avittorie 	= 11 ; 
$aSconfitte = 4 ;
$apotenza 	= 1 ;
$aLastFive	= 13;  // 1 pareggi 1 vittoria8/15 !!! 13/15
$aLastTen =23;		// 23 su 30
$aPareggi = $aGiocate -$avittorie -$aSconfitte ;




$bNome ="Betis";

$bGiocate 	= 20;
$bvittorie 	= 8 ; 

$bSconfitte = 9 ;
$bpotenza 	= 1 ;
$bLastFive 	= 8 ; // 1 vittoria 2 pareggi 8/15 max
$bLastTen = 15 ;  // 15 su 30 la meta
$bPareggi = $bGiocate -$bvittorie -$bSconfitte ;


echo "\n". $aNome ;

echo  round($aSconfitte / $aGiocate,2 )   ."\t \tA perdite";
echo "\n";
echo round($avittorie / $aGiocate ,2) . "\t A vincite " ;


echo "\n*******************************************"; 
echo "\n";

echo "\n". $bNome ;
echo   $bSconfitte /$bGiocate . "\t B perdite" ;
echo "\n";
echo $bvittorie / $bGiocate ." \t B vincite" ;

echo "\n";

$ret[]= AiPesi($avittorie,$bvittorie,$apotenza,$bpotenza ,$aGiocate, $bGiocate ,$aSconfitte ,$bSconfitte,$aLastFive,$bLastFive);

//var_export($ret);

function AiPesi ($avittorie,$bvittorie,$apotenza,$bpotenza ,$aGiocate, $bGiocate,$aSconfitte,$bSconfitte,$aLastFive,$bLastFive){

$thissegno1 	=0;    //$this->segno1;
$thissegno2 	=0;		//$this->segno2
$thissegnoX2 	=0;	   //$this->segnoX2;
$thissegnoX 	=0;		//$this->segnoX; 


// ci mettiamo anche il random
 $rda  = rand(1,3); 			

echo  $rda;

$aNome="Barcellona";
$bNome ="Betis";


$indexWinTeamA =null;
$indexWinTeamB =null;

$ret = null ;

$indexLostteamA =round( $aSconfitte / $aGiocate ,2 );
$indexLostteamB =round( $bSconfitte / $bGiocate ,2 );

$indexWinTeamA 	=round( $avittorie  / $aGiocate ,3 );
$indexWinTeamB 	=round( $bvittorie  / $bGiocate ,3 );


echo "*********************************";

echo "\n" ;
echo $indexWinTeamA  . "=A Win B=". $indexWinTeamB . " /";
echo "\n" ;

echo $indexLostteamA ."A Lost B ". $indexLostteamB ;
$retur =NULL;
$indiceMoltiplicazione = 2;

/*Attenzione:  l'if gestisce uno evento true  */

if (  ($indexWinTeamA > $indexWinTeamB)  && ($indexLostteamA < $indexLostteamB )) 
{
// se la squadra A un indice vittorie e un indice  perdite piu piccole di B
// grande squadra
// ultimo dato indice vittore 5 e 10  e dato da 13 su 15 punti massimi e 10  su 30 
#due vittore e un pareggio

	if ($aLastFive > 9 ) {
		$ret = "Eccezionale  A 3V1X ". $aNome ;
		$thissegno = "111";


	} else if ($aLastFive > 7 ){
		$ret = "Ottima A". $aNome;
		$thissegno = "11";


	} else 	if ($aLastFive > 4 ){

		$ret = "Benino1v2pareggi ". $aNome;
		$thissegno = "1";


	} else {
		$ret ="schifezza A ". $aNome;
		$thissegno = "ZeroA" ;


	}



} else 
{
// valori a decrescere

	if ($bLastFive > 9 ) {
		$ret = "Eccezionale B 3V1Pari". $bNome ;
		$thissegno = "222";

	}else if ($bLastFive > 7 ){


		$ret = "Ottima B  ". $bNome ;
		$thissegno = "22";



	} else 	if ($bLastFive > 4 ){

		$ret = "Buona  B". $bNome ;
		$thissegno = "2";


	}else {
		$ret ="schifezza B". $bNome ;
		$thissegno = "zeroB";


	}



}


return 	 array(  "segno"=>$thissegno, "scelta" => $ret  );	

return $ret ;

}


