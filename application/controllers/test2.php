<?php
# Hiroshima - Yokohama FC  G:21/V:9/Sc:9 - G:24/V:7/Sc:16

$aGiocate 	= 21 ;
$avittorie 	= 9  ; 
$aSconfitte = 9 ;
$apotenza 	= 0 ;
$aLastFive 	= 5 ; // 1 vittoria 2 pareggi



$bGiocate 	= 24 ;
$bvittorie 	= 7  ; 
$bSconfitte = 16;
$bpotenza 	= 0 ;
$aLastFive	= 4 ;  // 1 pareggi 1 vittoria



echo   $aSconfitte /$aGiocate  ."\t \tA perdite";
echo "\n";
echo $avittorie / $aGiocate . "\t A vincite " ;


echo "\n*******************************************"; 
echo "\n";


echo   $bSconfitte /$bGiocate . "\t B perdite" ;
echo "\n";
echo $bvittorie / $bGiocate ." \t B vincite" ;

$ret[]= AiPesi($avittorie,$bvittorie,$apotenza,$bpotenza ,$aGiocate, $bGiocate ,$aSconfitte ,$bSconfitte);

var_export($ret);

 function AiPesi ($avittorie,$bvittorie,$apotenza,$bpotenza ,$aGiocate, $bGiocate,$aSconfitte,$bSconfitte){
			
 	$thissegno1 	=0;    //$this->segno1;
 	$thissegno2 	=0;		//$this->segno2
 	$thissegnoX2 	=0;	   //$this->segnoX2;
 	$thissegnoX 	=0;		//$this->segnoX; 

 	$indexLostteamA = $aSconfitte / $aGiocate ;
 	$indexLostteamB = $bSconfitte / $bGiocate ;
 	$indexWinTeamA 	= $avittorie  / $aGiocate ;
 	$indexWinTeamB 	= $bvittorie  / $bGiocate ;

 	echo "***" . $indexLostteamA ;
	$retur =NULL;
	$indiceMoltiplicazione = 2;

	/*Attenzione:  l'if gestisce uno evento true  */

	if ( ($avittorie - $bvittorie) > 2  ) {
		$k = $avittorie - $bvittorie ;
		$apotenza = $apotenza + ( $indiceMoltiplicazione * $k);

	 		if($apotenza == $bpotenza ){
					$retur =  "pari A=";
				} elseif ( $apotenza > $bpotenza){
					$retur =  "squadraA1";
				} elseif ( $apotenza < $bpotenza){
					$retur =  "squadraA2";
				}
			} 
			elseif ( ($bvittorie - $avittorie ) > 2 )  {
				$k = $bvittorie - $avittorie ;
				$bpotenza = $bpotenza + ( $indiceMoltiplicazione * $k);
				echo  "\n ". $bpotenza  . "   B potenza " ;
				echo  "\n ". $apotenza  . "   A potenza " ;

		   		if($apotenza == $bpotenza ){
					$retur =  "pariB=";
				} elseif ( $apotenza > $bpotenza){
					$retur =  "squadraB1";
				} elseif ( $apotenza < $bpotenza){
					$retur =  "squadraB2";
				}
			}
			else {
				$retur =  "pariforze";
			}
	//stiamo definendo valori bassi di classifca tra meta e la fine .
	if( $apotenza < 20   and   $bpotenza < 20 ){
		if( $indexLostteamA > $indexLostteamB ){
		$retur= "MerdaX2";
	} else {
		$retur ="Merda1X";  // valore piu vicino al pareggio 0 0  
	}}


	if( $retur === "MerdaX2"  ){
	return 	 array(  "segno"=>$thissegnoX2, "scelta" => $retur  );	
	}

	if( $retur === "Merda1x"  ){
	return 	 array(  "segno"=>$thissegno1X, "scelta" => $retur  );	
	}

	if( $retur === "squadraA1" || $retur ==="squadraA2" ){
	return 	 array(  "segno"=>$thissegno1, "scelta" => $retur  );	
	}

	if( $retur === "squadraB1" || $retur ==="squadraB2" ){
	return 	 array(  "segno"=>$thissegno2, "scelta" => $retur  );	
	}

	if( $retur === "pariforze"  ){
	return 	 array(  "segno"=>$thissegnoX, "scelta" => $retur  );	
	}

		echo $retur ;

	return $retur ;
}
