<?php
defined('BASEPATH') OR exit('No direct script access allowed');



class Scommesse extends CI_Controller {




public  $all ;

public function index()	{	

	


	$template = array(
		'table_open'            => '<table  id=tableScommesse width=100% border=1 >',
		'thead_open'            => '<thead>',
		'thead_close'           => '</thead>',
		'heading_row_start'     => '<tr>',
		'heading_row_end'       => '</tr>',
		'heading_cell_start'    => '<th>',
		'heading_cell_end'      => '</th>',
		'tbody_open'            => '<tbody>',
		'tbody_close'           => '</tbody>',
		'row_start'             => '<tr class=lightgrey>',
		'row_end'               => '</tr>',
		'cell_start'            => '<td>',
		'cell_end'              => '</td>',
		'row_alt_start'         => '<tr class=white>',
		'row_alt_end'           => '</tr>',
		'cell_alt_start'        => '<td>',
		'cell_alt_end'          => '</td>',
		'table_close'           => '</table>'
	);		

$this->load->library('calendar');	
$data['calendar']= $this->calendar->generate();
$this->load->library('table');		
$this->load->database();
$this->load->model('scommesse_model','scommesse');
$this->load->model('config_model', 'scrivi');//


$seg1 =0;
$seg2 =0;
$segx =0;
$evento =0;
$segNG =0;
$segGG =0;

$AValobj = new stdClass;	  
$BValobj =	new stdClass;	  
$stat = new stdClass;
		
$l =  (isset($_GET['like']) )? 	$_GET['like']: "scommesse" ;				# code...
$limit= (isset($_GET['limit']) )? $_GET['limit'] :30;
$test = (isset($_GET['test']))? true  : false  ; 

$this->scommesse->delete_table();
$query = $this->scommesse->default($l,$limit);	
$SquadraPower = $this->scommesse->obj_squadreForti();

$new =[]; 
$StrValore ="-"; 
$squadraAValo="mk";
$squadraBValo="mk";

$all = null ;



foreach ($query as  $value) {
	$StrValore ="-"; 
	$seg1 		= $value['segno1'];
	$seg2 		= $value['segno2'];
	$segx 		= $value['segnox'];
	$evento 	= $value['evento'];
	$segNG 		= $value['segnoN'];
	$segGG 		= $value['segnoG'];

	$stat->dc12 		= $value['dc12'];
	$stat->dc1x  		= $value['dc1x'];
	$stat->dc2x 		= $value['dc2x'];
	$stat->segno1		= $value['segno1'];
	$stat->segno2 		= $value['segno2'];
	$stat->segnoGG 		= $value['segnoG'];
	$stat->segnoNoGol 	= $value['segnoN'];
	$stat->segnoNoGol 	= $value['segnoNoGol'];
	$stat->segnoUnder25 = $value['segnoUnder25'];
	$stat->segnoUO2 	= $value['segnoUO2'];
	$stat->segnox 		= $value['segnox'];
	$stat->sevento 	    = $value['evento']; 

	$dt =$value['data'];

	$ShortEvento = str_replace("[Europa League / Europa League ]", "[EuropaLeague / EuropaLeague ] ", $evento);
	$ShortEvento = str_replace("[Champions League / Champions League]", "[ChampionsLeague / Champ ]", $ShortEvento);
	$ShortEvento = str_replace("[Francia / Ligue 1]", "[L1] ", $ShortEvento);
	$ShortEvento = str_replace("[Inghilterra / Premier League]", "[PL] ", $ShortEvento);
	$ShortEvento = str_replace("[Italia / Serie A]", "[SA] ", $ShortEvento);
	$ShortEvento = str_replace("[Italia / Serie B]", "[SB] ", $ShortEvento);
	$ShortEvento = str_replace("[Spagna / Liga]", "[Liga]", $ShortEvento);
	$ShortEvento = str_replace("[Svezia / Svezia I Div]", "[  AllSveskan ]", $ShortEvento);
	$ShortEvento = str_replace("[Germania / Bundesliga]", "[Bundesliga] ", $ShortEvento);


	$value['evento']=$ShortEvento;

	$squadre = explode("-", $evento );	

	var_dump($squadre);

	$string =$squadre[0];
	$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
	$replacement = '${3}';

	$squadraA = preg_replace($pattern, $replacement, $string);
			 

		if ( strlen($squadraA)>25  ) {
			echo "preg match da rifare attivazione nel caso ci siano dei return nel database (caratteri errati nel database)";
			echo $squadraA ."<br>";
		}

		$squadraB = trim($squadre[1]);

		$AValobj =  	$this->AggiornaSquadra($squadraA);	
		$BValobj =		$this->AggiornaSquadra($squadraB);		




		$id  = $value['note'];				


		if ( $test ){

		//	 var_export($AValobj);
		}

	



		$StrValore=null;
		$StrValoreDati= null;
			$squadraAValo = "G:". $AValobj->Giocate. "/V:". $AValobj->Vittorie ."/Sc:" .$AValobj->Perse."" ;
			$squadraBValo = "G:". $BValobj->Giocate . "/V:". $BValobj->Vittorie."/Sc:" .$BValobj->Perse."" ;

		foreach ( $SquadraPower as $nome){	

			if(  $nome->sq_nome=== trim($squadraA)) {
				$squadraAValo = "<b>".$squadraAValo."</b> <img width=30 height=30 src='".$nome->pic. "'></img>";
				$AValobj->Potenza = $nome->sq_forza;


			} 
			if(  $nome->sq_nome=== trim($squadraB)) {
				$squadraBValo = "<b>".$squadraBValo."</b><img width=30 height=30 src='".$nome->pic. "'></img>";
				$BValobj->Potenza = $nome->sq_forza ;
				}
			}

			$retAIanalisi = null ;
				 if ($AValobj->Giocate > 0 && $BValobj->Giocate > 0 ){
						$Ai = new ArtificialIntelligence();
							$Ai->Set_Analisi_A($AValobj);
							$Ai->Set_Analisi_B($BValobj);
							$Ai->Set_quote($stat);
						  $retAIanalisi= $Ai->logica();

			}

		$StrValore = " " . $retAIanalisi ." ";
	$pattern = '/Premier League/i';

	if (preg_match($pattern, $evento)){ 	
 	 (is_null( $StrValore))? $StrValore = "<span class='evi2'> Segno DC12 / Segno Over 2.5 /REGxx</span>" : $StrValore = $StrValore ;
	}  
	    $StrValoreDati = "<span class=''> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;
		$squadraValTot = $squadraAValo ."-". $squadraBValo ;

     	$this->registra_scommesse( $StrValore ,$id ,$squadraA, $squadraB,$dt,$squadraValTot , $seg1,$segx,$seg2,$segGG,$segNG);

		$value['valore']= $StrValore;
		$value['match5']=$StrValoreDati;
		unset($value['segno1']) ;		// una volta fatti i calcoli non mi servrono piu 	
		unset($value['segno2']);
		unset($value['segnox']);
		unset($value['segnoG']);
		unset($value['segnoN']);
		unset($value['note']);	
		unset($value['segnoUnder25']);	
		unset($value['segnoUO2']);	
		$Ai = null ; //destroy

		$new[] = $value;     
	}

	//var_dump($value );	
	$c100 =  array('Evento',' Data',' - ',' 1 '	,' X '	,' 2 '	,' GG '	,' NG ',' UN25 ',' OV25 '	,' 1X '	,' 12 '	,' X2 '	,' Valore '	,'S','Situazione'	);
	$this->table->set_heading($c100 );
	$this->table->set_template($template);
	$Scommesse=	$this->table->generate($new);
	$data['Scommesse'] = $Scommesse  ;

	$data['Scommessetesto'] =  " Analisi Automatica Dati AAD  "  ;
	//$this->load->view('scommesseView' ,  $data  );
	$this->load->view('/boot4/scommesseView' ,  $data  );

}

public function html_save_scommesse(){
	$this->load->database();
	$this->load->model('genius_model','genius');	
	$this->genius->RenameSchedine();
}



	/*

		 Questa funzione aggiorna i dati della squara in modo di avere 
		 dei dati sempre precisi
		 chiama una procedura 

		 Array ( [0] => Array ( [Squadra] => Manchester United [giocate] => 0 [VittorieCasa] => 0 [vittorieFuori] => 0 [vittorieTotali] => 0 [PerseIncasa] => 0 [PerseFuoriCasa] => 0 [perse] => 0 [pareggiate] => 0 [Gol_Fatti] => [GolSubiti] => ) ) 

	*/


private function AggiornaSquadra($squadra)
{


	if (!strcasecmp($squadra,"Paris Saint" >= 0 )){
		$squadra ="Paris SG";
	}

	if (!strcasecmp(trim($squadra),"G/Osaka")){
		$squadra ="G-Osaka";
	}

	if (!strcasecmp(trim($squadra),"C/Osaka")){
		$squadra ="C-Osaka";
	}

	if (!strcasecmp($squadra,"Oita Trinita")){
		$squadra ="Oita";
	}


	if (!strcasecmp($squadra,"Shonan Bellmare ")){
		$squadra ="Oita";
	}
	if (!strcasecmp($squadra,"Yokohama")){
		$squadra ="Yokohama FC";
	}

	if (!strcasecmp($squadra,"Lille")){
		$squadra ="Lilla";
	}
	if (!strcasecmp($squadra,"Bayern Monaco")){
		$squadra ="Bayern";
	}
	if (!strcasecmp($squadra,"Manchester United Fc")){
		$squadra ="Manchester Utd";
	}

	if (!strcasecmp($squadra,"West Ham United Fc")){
		$squadra ="West Ham";
	} 

	if (!strcasecmp($squadra,"Real Betis")){
		$squadra ="Betis";
	} 

	

	$dati = new stdClass;	  

	$dati->Giocate 		=0; // $sq1[0]['giocate'];
	$dati->Vittorie 	=0; // $sq1[0]['VittorieTotali'];
	$dati->Perse 		=0; // $sq1[0]['PerseTotali'];
	$dati->StatMediaGol =0; // $sq1[0]['StatMediaGol'];
	$dati->PuntiTotali	=0; //	$sq1[0]['PuntiTotali'];
	$dati->Nomesquadra 	="test"; // $squadra ;
	$dati->Potenza		=0; //	$sq1[0]['PuntiTotali'];	

	$this->load->database();
	$this->load->model('scommesse_model','scommesse');	

	if (  strlen( $squadra ) > 3 ) {

		$sq1  =   $this->scommesse->proceduraCall( $squadra )  ; 
	//	$dati = "G:". $sq1[0]['giocate']  . "/V:". $sq1[0]['VittorieTotali'] ."/Sc:" .$sq1[0]['PerseTotali'] ."" ;

			$dati->Giocate = $sq1[0]['giocate'];
			$dati->Vittorie = $sq1[0]['VittorieTotali'];
			$dati->Perse 	= $sq1[0]['PerseTotali'];
			$dati->StatMediaGol = $sq1[0]['StatMediaGol'];
			$dati->PuntiTotali=	$sq1[0]['PuntiTotali'];
			$dati->Nomesquadra = $squadra ;
		}

return $dati;

}





public function registra_scommesse($scommesseValore,$id,$sqH ,$sqOut,$dt, $squatot,$seg1,$segx,$segn2,$segg=100,$seng=100){

	
	$this->index 		= null;
	$this->Scommessa 	= addslashes($scommesseValore);
	$this->id 			= $id  ;
	$this->segno2 		= addslashes($segn2) ;
	$this->GolGolSegno 	= addslashes($segg) ; 
	$this->SegnoNoGoal 	= addslashes($seng) ;
	$this->SquadraHome 	= addslashes(   $sqH) ;
	$this->SquadraOUT 	= addslashes($sqOut) ;
	$this->giorno 		= $dt ; 
	$this->UltimiRisultati = $squatot;
	$this->segno1 		=addslashes($seg1);
	$this->segnox 		= addslashes($segx); 

	$ret =  $this->db->insert('schedine.Scommesse', $this);

	return null ;

}




private	 function history()
		 {
		 	
		 	$template = array(
		 		'table_open'            => '<table border="0" width="80%" id="tableScommesse" class="compact hover" >',
		 		'thead_open'            => '<thead>',
		 		'thead_close'           => '</thead>',
		 		'heading_row_start'     => '<tr>',
		 		'heading_row_end'       => '</tr>',
		 		'heading_cell_start'    => '<th>',
		 		'heading_cell_end'      => '</th>',
		 		'tbody_open'            => '<tbody>',
		 		'tbody_close'           => '</tbody>',
		 		'row_start'             => '<tr class=lightgrey>',
		 		'row_end'               => '</tr>',
		 		'cell_start'            => '<td>',
		 		'cell_end'              => '</td>',
		 		'row_alt_start'         => '<tr class=white>',
		 		'row_alt_end'           => '</tr>',
		 		'cell_alt_start'        => '<td>',
		 		'cell_alt_end'          => '</td>',
		 		'table_close'           => '</table>'
		 	);
		 	$this->load->library('calendar');

		 	$data['calendar']= $this->calendar->generate();
		 	$this->load->library('table');

		 	$this->load->database();
		 	$this->load->model('scommesse_model','scommesse');
		 	$query = $this->scommesse->history();	

		 	$c100 =  array('Evento',' data'	,' - '	,' 1 '	,' x '	,' 2 ',' GG ',' NG ',' OV25 ',' UN25 ',' 1x '
		 		,' 2x ',' 12 ',' valore ',' icon '	);
	//	$this->table->set_heading($c100 );
		 	$this->table->set_template($template);
		 	$Scommesse=	$this->table->generate($query);
		 	$data['Scommesse'] = $Scommesse  ;

		 	$data['Scommessetesto'] =  " Analisi Automatica Dati  AAD"  ;
		 	$this->load->view('scommesseView' ,  $data  );
		 }


		}



class ArtificialIntelligence  {


	/*

	I gotta stay high all the time
	To keep you off my mind
	Ooh-ooh, ooh-ooh
	High all the time
	To keep you off my mind
	Ooh-ooh, ooh-ooh
	Spend my days locked in a haze
	Trying to forget you babe
	I fall back down
	Gotta stay high all my life
	To forget I'm missing you
	Ooh-ooh, ooh-ooh
	Ooh-ooh, ooh-ooh
	Ooh-ooh, ooh-ooh
	I gotta stay
	Ooh-ooh, ooh-ooh
	I gotta stay
	I gotta stay
	I gotta stay high all the time
	To keep you off my mind
	Ooh-ooh, ooh-ooh
	High all the time
	To keep you off my mind
	Ooh-ooh, ooh-ooh
	Spend my days locked in a haze
	Trying to forget you babe
	I fall back down
	Gotta stay high all my life
	To forget I'm missing you
	I gotta stay
	*/

	public  $data 			='20180427' ;
	public  $dc12 			=0;
	public  $dc1x  			=0 ;
	public  $dc2x 			=0;
	public  $evento 		=  'test SPAGNA 0 I DIVISIONE 0 Levante 0 Siviglia ' ;
	public  $note 			='998' ;
	public  $segno1 		=0; 
	public  $segno2 		=0 ;
	public  $segnoGG 		=0;
	public  $segnoNoGol 	=0 ;
	public  $segnoUnder25  	=0 ;
	public  $segnoUO2 		=0 ;
	public  $segnox 		=0 ;
	public  $squadraA 		="";
	public 	$sqA_arr 		=NULL ;
	public  $squadraB 		=NULL;
	public  $squadra 		='test';

	const LEVEL_INFO = 1;
	   const LEVEL_WARNING = 2;
	   const LEVEL_ERROR = 3;



	public function Sq ($squadraAValo,$squadraBValo){

				$this->sqA_arr = 	explode("/",$squadraAValo );		
				$this->sqB_arr =	explode("/",$squadraBValo);
				var_export($this->sqB_arr);
				$this->analisi();
			}



			/*
			
				Roma     08 October 2020 (Thursday)
				TODO:		vengono fatte delle valutazioni e seescono piu
					di una vengono pesate in base al loro valore
			
				Commento 
			
			*/
			
			

	public  function logica(){

	$ret= null ;
	$reg8=0;
	$reg10=0;
	$reg9=0;
		/*la squadra a e piu forte della b con uno scarti di 3 partite vinte*/

		if ( ($this->sqA_Vinte - $this->sqB_Vinte) >3) {
			$ret[]= array(  "segno"=>  $this->segno1, "scelta" => "WinA"  );
		}

		/*la squadra B e piu forte della A con uno scarti di 3 partite vinte*/

		if ( ($this->sqB_Vinte - $this->sqA_Vinte)>3) {
			$ret[]= array(  "segno"=>$this->segno2, "scelta" => "WinB"  );			

		} 

		if ( ($this->sqA_Vinte - $this->sqB_Vinte) >=5) {
			$ret[]= array(  "segno"=>  $this->segno1, "scelta" => "WinAA"  );
		}
		if ( ($this->sqB_Vinte - $this->sqA_Vinte)>=5) {
			$ret[]= array(  "segno"=>$this->segno2, "scelta" => "WinBB"  );			

		} 
				
		/*la media dei gol e superiore a 1 */
		if ( $this->sqA_StatMediaGol>1.4 && $this->sqB_StatMediaGol>1.4 ){
			$ret[]= array(  "segno"=>$this->segnoGG, "scelta" => "regGolGol"  );			
		}

		if( $this->segnox>0 and $this->segnox<3){
			#regola 11
			$ret[]= array(  "segno"=>$this->segnox, "scelta" => "reg11"  );		

		}
		if (  $this->segno2<=1.63)  {
				 	#regola12
			$ret[]= array(  "segno"=>$this->segno2, "scelta" => "reg12"  );		

				}

		if  ($this->segno1 <1.65  && $this->segno2>=6) {
				 	#regola13
		 	$ret[]= array(  "segno"=>$this->segnoNoGol, "scelta" => "SegnoNG"  );		

				}

	  	if ((($this->segno2>1 && $this->segno2 >=1.63 ) && $this->segno1>=7) ) {
	  			 #regola14
			$ret[]= array(  "segno"=>$this->segno2, "scelta" => "reg14"  );		
				} 


		 if (   ( $this->segnox >3.05 && $this->segnox<3.3) && ($this->segno2>2.50 &&  $this->segno2<3.0  )  )
		{#regola16
			#$ret[]= array(  "segno"=>$this->segnoGG, "scelta" => "reg15"  );		
		}			

		if (  !($this->segno1 <= $this->segno2)  and (round( ($this->segno1 - $this->segno2 ) ,2) <= 0.6)  ) {
				$ret[]= array(  "segno"=>$this->dc12, "scelta" => "DC12"  );	


			} 

			

			 /* continua e squadre con tanti pareggi  */
			 if ( $this->sqA_pareggi > 4 && $this->sqB_pareggi>5 ){
			 	$ret[]= array(  "segno"=>$this->segnox, "scelta" => "reg18"  );			
			 }
			 			 
					
	$ret[]= $this->AiPesi($this->sqA_Vinte, $this->sqB_Vinte,$this->sqA_Potenza, $this->sqB_Potenza, $this->sqA_Giocate , $this->sqB_Giocate , $this->sqA_sconfitte , $this->sqB_sconfitte);					 

					 /* continua e squadre con tanti pareggi  */
			if ( $this->segnox < 3 ) {
					 	$ret[]= array(  "segno"=>$this->segnox, "scelta" => "xfactor"  );	

					 }
					 


				$x =  count($ret)-1;


				if  ( $x>=0 ) { 

						sort($ret); // lascia la doppia sort 
						arsort($ret);
						echo"<br>";
					//    echo $this->sqA_nomeSquadra;
					//	var_export($ret);
						echo   $ret[$x]['scelta'] ." " . $ret[$x]['segno'];
						return $this->converti($ret[$x]['scelta']);

				} else {

					return  $this->converti(" *** ");
				}
				

				 
			}


	public  function Set_Analisi_A($sqa) {

				$this->sqA_Giocate =  	$sqa->Giocate;
				$this->sqA_Vinte =   $sqa->Vittorie;
				$this->sqA_sconfitte =  $sqa->Perse ;
				$this->sqA_nomeSquadra = $sqa->Nomesquadra;
				$this->sqA_StatMediaGol = $sqa->StatMediaGol;
				$this->sqA_Potenza = $sqa->Potenza ;
				$this->sqA_PuntiTotali=	$sqa->PuntiTotali;
				$this->sqA_pareggi=$sqa->Giocate -( $sqa->Vittorie + $sqa->Perse);



			}

	public  function Set_Analisi_B($sqb) {
			$this->sqB_Giocate =  $sqb->Giocate ;
			$this->sqB_Vinte =  $sqb->Vittorie ;
			$this->sqB_sconfitte =  $sqb->Perse ;
			$this->sqB_nomeSquadra = $sqb->Nomesquadra;
			$this->sqB_StatMediaGol = $sqb->StatMediaGol;
			$this->sqB_PuntiTotali=	$sqb->PuntiTotali;
			$this->sqB_Potenza = $sqb->Potenza ;


			$this->sqB_pareggi=$sqb->Giocate -( $sqb->Vittorie + $sqb->Perse);



		}


		public function Set_quote($quote) {

			$this->segno1 = $quote->segno1;	
			$this->segnox = $quote->segnox;
			$this->segno2 = $quote->segno2	;
			$this->segnoGG = $quote->segnoGG;
			$this->segnoNoGol = $quote->segnoNoGol;
			$this->segnoUO2 = $quote->segnoUO2	;
			$this->segnoUnder25  = $quote->segnoUnder25	;
			$this->dc1x  = $quote->dc1x 	;
			$this->dc2x = $quote->dc2x 	;
			$this->dc12 = $quote->dc12 	;

		}




 private function AiPesi ($avittorie,$bvittorie,$apotenza,$bpotenza ,$aGiocate, $bGiocate,$aSconfitte,$bSconfitte){
			
 	$thissegno1 	=  $this->segno1;
 	$thissegno2 	=  $this->segno2;
 	$thissegnoX2 	= $this->dc2x;
 	$thissegnoX 	= $this->segnox; 


 	$indexLostteamA = $aSconfitte / $aGiocate ;
 	$indexLostteamB = $bSconfitte / $bGiocate ;
 	$indexWinTeamA 	= $avittorie  / $aGiocate ;
 	$indexWinTeamB 	= $bvittorie  / $bGiocate ;

 	echo "***" . $indexLostteamA ;
	$retur ="";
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

//	echo $retur ;


	if( $retur === "MerdaX2"  ){
	return 	 array(  "segno"=>$thissegnoX2, "scelta" => $retur  );	
	}

	if( $retur === "Merda1X"  ){
	return 	 array(  "segno"=>$this->dc1x, "scelta" => $retur  );	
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

//		echo $retur ;

	return $retur ;
}




/*


private function AiPesi ($avittorie,$bvittorie,$apotenza,$bpotenza){
			
		$retur =Null;
		$indiceMoltiplicazione = 2;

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

			} elseif ( ($bvittorie - $avittorie ) > 2 )  {
				$k = $bvittorie - $avittorie ;
				$bpotenza = $bpotenza + ( $indiceMoltiplicazione * $k);

		if($apotenza == $bpotenza ){
					$retur =  "pariB=";
				} elseif ( $apotenza > $bpotenza){
					$retur =  "squadraB1";
				} elseif ( $apotenza < $bpotenza){
					$retur =  "squadraB2";
				}

			} else {
				$retur =  "pariforze";
			}


		if( $retur === "squadraA1" || $retur ==="squadraA2" ){
		return 	 array(  "segno"=>$this->segno1, "scelta" => $retur  );	
		}

		if( $retur === "squadraB1" || $retur ==="squadraB2" ){
		return 	 array(  "segno"=>$this->segno2, "scelta" => $retur  );	
		}

		if( $retur === "pariforze"  ){
		return 	 array(  "segno"=>$this->segnox, "scelta" => $retur  );	
		}

		echo $retur ;

		return $retur ;
	}

**/

private function converti($st){


			switch ($st) {

				
				case "pariforze":
				$StrValore = "<span class='evi6'>AI: powerA</span>";
				break;	
				case "potenzaA+forte":
				$StrValore = "<span class='eviAi'>AI: powerA</span>";
				break;	
				case "potenzaB+forte":
				$StrValore = "<span class='evi2'>AI: powerB</span>";
				break;	
				case "xfactor":
				$StrValore = "<span class='evi6'>X Factor</span>";
				break;	

				case "squadraB2":
				$StrValore = "<span class='eviAi'>Power Win B1</span>";
				break;	
				
						
				case "squadraB1":
				$StrValore = "<span class='eviAi'>Power Win B2</span>";
				break;	
				
				case "squadraA2":
				$StrValore = "<span class='eviAi'>Power Win A2</span>";
				break;	
				case "squadraA1":
				$StrValore = "<span class='evi2'>Power Win A1</span>";
				break;	

				case "WinA":
				$StrValore = "<span class='eviAi'>Vittoria sq.A </span>";
				break ;
				
				case "WinB":
				$StrValore = "<span class='evi2'>Vittoria sq.B </span>";
				break ;

				case "WinAA":
				$StrValore = "<span class='eviAi'>Vittoria sq.A++ </span>";
				break ;
				
				case "WinBB":
				$StrValore = "<span class='evi2'>Vittoria sq.B++ </span>";
				break ;
				case "regGolGol":
				$StrValore = "<span class='eviAi'>AI: GG *>1 </span>";
				break ;
				case "reg11":
				$StrValore  = "<span  class='evi1'>Segna X fisso !/ Sempre pareggio/REG11 </span>";
				break ;
				case "reg12":
				$StrValore  = "<span class='eviAi'>Segna 2 /REG2 </span>";
				break ;

				case "SegnoNG":
				$StrValore  = "<span class='evi2'>Segna 1 + No Goal AI </span>";
				break ;
				case "reg14":
				$StrValore  = "<span class='eviAi'>Segna 2 Vincente +   No Goal /REG 4</span>";
				break ;
				case "reg15":
				$StrValore  = "<span class='eviAi'>Regno del GOL GOL / REG 6 </span>";
				break ;
				case "DC12":
				$StrValore  = "<span class='evi2'>AI:DC1/2  </span>";
				break ;


				case "WinPochiGol":
				$StrValore  = "<span class='evi1'>Segno AI: 1 testato </span>";
				break ;

				case "reg18":
				$StrValore  = "<span class='eviAi'>Pareggi in storia </span>";
				break ;
				case "***":
				$StrValore = "<span class='eviAi'> AI nulla </span>";
				break ;
				default:
				$StrValore = " non trovato" . $st ;
				break;
				
			} 

		return $StrValore;

		}

		}