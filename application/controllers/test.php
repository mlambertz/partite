<?php
//	$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';


	

	//	var_dump($SquadraPower);

		$seg2 = 2.70;
		$seg1 = 1.67;
		$segx = 3.06;
		$segGG =1.70 ;
		$segNG =0;

		$StrValore=null;
		$StrValoreDati= null;

		$squadraAValo="G:65/V:33/Sc:26"  ;

		$squadraBValo="G:64/V:17/Sc:36";

		$dati = new stdClass;	  

		
		$dati->Giocate = 12;
		$dati->Vittorie = 31;
		$dati->Perse 	= 32;

		$dati->Nomesquadra="testdiazzoA";

	


		if( $segx>0 and $segx<3){
			#regola 0 DEVI CAMBIARE IL CSS DEVE ESSERE ROSSO
			$StrValore  = "<span  class='evi7'>Segna X fisso !/ Sempre pareggio/REG0 </span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";



		} else if ( ($seg1>2.54 and $seg1<2.62) and ($segx>2.90 and $segx< 3.4) and ( $seg2>	2.8 and $seg2<3.1)){
			//regola1
			$StrValore  = "<span class='evi1'> Segna  No GOAL / esempio 1-0 / REG 1</span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";

		} else if ($seg2<=1.63) 
		 {
		 	#regola2
		 	$StrValore  = "<span class='evi1'>Segna 2 /REG2 </span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
		} else if  (($seg1>1 and $seg1 <1.65 ) and $seg2>5) {
		 	#regola3
			$StrValore  = "<span class='evi1'>Segna 1 + No Goal /REG 3 </span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
		} else if 

		((($seg2>1 and $seg2 >=1.63 ) and $seg1>5) ) 
		{ #regola4
			$StrValore  = "<span class='evi1'>Segna 2 Vincente +   No Goal /REG 4</span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
		} 

		 else if (   ( $segx >3.05 and $segx<3.3) && ($seg2>2.50 and  $seg2<3.0  )  )
		{#regola6
			$StrValore  = "<span class='evi1'>Regno del GOL GOL / REG 6 </span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";
		}


		else if ( ($seg1>2.55 and $seg1<2.63) and ($segx>2.90 and $segx< 3.4) and ( $seg2>	2.60 and $seg2<3))
		{	#regola7

			$StrValore  = "<span class='evi1'>Segna Over2.5 / Segna  Goal /REG7 </span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>";


		}
		 
		 else if ( $seg2 >=2.6 and $seg2 <= 3.8  and $seg1 >= 2.3  and $seg1 < 2.55 and $segx >2.00 )
		 {	#regola8
			
			$StrValore = "<span class='evi1'> Segno GG / Segno Over 2.5 /REG8 </span>";
			$StrValoreDati = "<span class='evi1'> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;

		}  elseif ($seg1 >= 1.9 and $seg1 <= 2.1 ) {
			#regola9
			$StrValore  = "<span class='evi2'>Segno  DC1/2 / reg9</span>";
			$StrValoreDati  = "<span class=''> " .  $squadraAValo  ." - ".   $squadraBValo  ."</span>"     ;

		}  elseif ( ($seg2 >=2 and $seg2 <= 5)  and ($seg1 >= 2.60  and $seg1 < 3) and ($segNG>1.30 and $segNG<1.50) )
		{	#regola10
			$StrValore = "<span class='evi1'> Segno GG / Segno Over 2.5 /REG10 </span>";
			$StrValoreDati = "<span class=''> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;
		 } else if ( $segGG<=1.63) {	#regola11
			$StrValore = "<span class='evi2'> Segno GG < 1.63 /REG11 </span>";

		} 


echo $StrValore ;
echo $StrValoreDati;


class ArtificialIntelligence  {

	public  $squadra ='test';
	public  $note ='998' ;
	public  $data =  '20180427' ;
	public  $evento =  'test SPAGNA 0 I DIVISIONE 0 Levante 0 Siviglia ' ;
	public  $segno1 =  3.80;
	private  $segnox =  3.50 ;
	public  $segno2 =  1.95 ;
	public  $segnoGG =  1.95;
	public  $segnoNoGol =  1.75 ;
	public  $segnoUO2 =   1.63 ;
	public  $segnoUnder25  =  2.15 ;
	public  $dc1x  =  1.82 ;
	public  $dc2x =  1.25;
	public  $dc12 =  1.29;

	public  $squadraA ="";
	public $squadraB = "";

	public $sqA_arr = null ;



	public function Sq ($squadraAValo,$squadraBValo){

		$this->sqA_arr = 	explode("/",$squadraAValo );		
		$this->sqB_arr =	explode("/",$squadraBValo);
		var_export($this->sqB_arr);
		$this->analisi();
	}

	public  function logica(){

		echo $this->sqB_Vinte;
		echo $this->sqA_Vinte;

		if ( $this->sqA_Vinte > $this->sqB_Vinte) {
			echo "squada " . $this->sqA_nomeSquadra;


		} else 
		{

			echo "squadar A". $this->sqB_nomeSquadra;
		}


	}

	public  function Set_Analisi_A($sq){

		$this->sqA_Giocate =  	$sq->Giocate;
		$this->sqA_Vinte =   $sq->Vittorie;
		$this->sqA_sconfitte =  $sq->Perse ;
		$this->sqA_nomeSquadra = $sq->Nomesquadra;

	}

	public  function Set_Analisi_B($sqb){
	$this->sqB_Giocate =  $sqb->Giocate ;
	$this->sqB_Vinte =  $sqb->Vittorie ;
	$this->sqB_sconfitte =  $sqb->Perse ;
}
}



$Ai = new ArtificialIntelligence();
echo $Ai->Set_Analisi_A($dati);



$dati->Giocate = 150;
$dati->Vittorie = 18;
$dati->Perse 	= 330121;


echo $Ai->Set_Analisi_B($dati);
var_dump($Ai);

echo $Ai->logica();
