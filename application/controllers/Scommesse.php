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

$AllInfortmation=0;

$AValobj 	= new stdClass;	  
$BValobj 	= new stdClass;	  
$stat 		= new stdClass;
		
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

	$ShortEvento = str_replace("[EuropaLeague / EuropaLeague]", "[Uefa] ", $evento);
	$ShortEvento = str_replace("[Champions League / Champions League]", "[Champ] ", $ShortEvento);
	$ShortEvento = str_replace("[Champion / Champ]", "[Champ] ", $ShortEvento);


	$ShortEvento = str_replace("[Francia / Ligue 1]", "<a href='https://www.diretta.it/calcio/francia/ligue-1/'>[L1]</a> ", $ShortEvento);
	$ShortEvento = str_replace("[Inghilterra / Premier League]", "<a href='https://www.diretta.it/calcio/inghilterra/premier-league/'>[PL]</a> ", $ShortEvento);
	$ShortEvento = str_replace("[Italy / Serie A]", "<a target='a' href='https://www.diretta.it/serie-a/'> [SA]</a> ", $ShortEvento);
	$ShortEvento = str_replace("[Italy / Serie B]", " <a target='_blank' hre='https://www.diretta.it/serie-b/ ' >[SB] </a>", $ShortEvento);
	$ShortEvento = str_replace("[Spagna / Liga]", "<a target='_blank' hre=' https://www.diretta.it/calcio/spagna/laliga/' >[Liga]</a>", $ShortEvento);
	$ShortEvento = str_replace("[Svezia / AllSveskan]", "<a target='_blank' hre='https://www.diretta.it/calcio/svezia/allsvenskan/ ' >[AllSveskan]</a>", $ShortEvento);
	$ShortEvento = str_replace("[Germany / Bunden]", "<a target='_blank' hre='https://www.diretta.it/calcio/germania/bundesliga/ ' >[Bunden] </a>", $ShortEvento);
	$ShortEvento = str_replace("[Giappone / Giappone 1]", "<a target='_blank' hre='https://www.diretta.it/calcio/giappone/j1-league/' >[J1]</a> ", $ShortEvento);	
	$ShortEvento = str_replace("[Japan / J1]", "<a target='_blank' hre='https://www.diretta.it/calcio/giappone/j1-league/' >[J1] </a>", $ShortEvento);		
	
	$value['evento'] = $ShortEvento;
	         
	        $squadre = explode("-", $evento );	
			 $string = $squadre[0];
			$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
		$replacement = '${3}';
			$squadraA = preg_replace($pattern, $replacement, $string);
			 

if ( strlen($squadraA)>25  ) {

	echo "preg match da rifare attivazione nel caso ci siano dei return nel database (caratteri errati nel database)";
	echo $squadraA ."<br>";

	die("caratteri spuri nel database");
		
	}
	
	$squadraB = trim($squadre[1]);
	$AValobj =  	$this->AggiornaSquadra($squadraA);	
	$BValobj =		$this->AggiornaSquadra($squadraB);		

	$id  = $value['note'];	

	echo "<hr style='color:red;'>";			
	if ( $test ){

		var_export($AValobj);

		var_export($BValobj);

		}

		$StrValore=null;
		$StrValoreDati= null;

			$squadraAValo = "G:". $AValobj->Giocate. "/V:". $AValobj->Vittorie ."/Sc:" .$AValobj->Perse."" ;
			$squadraBValo = "G:". $BValobj->Giocate . "/V:". $BValobj->Vittorie."/Sc:" .$BValobj->Perse."" ;

		foreach ( $SquadraPower as $nome) {	

	
			// Se non viene machata fra li squadre di Giornate

			// fix  G-Osaka  invece di G/Osaka
			// fix  C-Osaka  invece di c/Osaka

			//  TODO fix me 
	if(  trim($nome->sq_nome) === trim($squadraA)) {
				$squadraAValo = "<img width=30 height=30 src='".$nome->pic. "'></img><b>".$squadraAValo."</b> ";
			//	$AValobj->Potenza = $nome->sq_forza;

				if (  -50 >=$AValobj->Potenza  ){
					// per le squadre giapponese dalla serie b senza STorico
					$squadraAValo ="<strike>".$squadraAValo."</strike>";					
				}


			} 

			// fix  G-Osaka  invece di G/Osaka
			// fix  C-Osaka  invece di c/Osaka

			//  TODO fix me   ggg
	
	if(  trim($nome->sq_nome)=== trim($squadraB) ) {

		$squadraBValo = "<b>".$squadraBValo."</b><img width=30 height=30 src='".$nome->pic. "'></img>";

		// fix  G-Osaka  invece di G/Osaka
		// fix  C-Osaka  invece di c/Osaka

		//  TODO fix me 
		
		if (  -50 >=$BValobj->Potenza    ){
			// per le squadre giapponese dalla serie b senza STorico
			$squadraBValo ="<strike>".$squadraBValo."</strike>";		
		}
		}
			}

		$retAIanalisi = NULL ;			

			if ($AValobj->Giocate > 0 && $BValobj->Giocate > 0 ){
				$Ai = new ArtificialIntelligence();
				$Ai->Set_Analisi_A($AValobj);
				$Ai->Set_Analisi_B($BValobj);
				$Ai->Set_quote($stat);
				$retAIanalisi= 	 $Ai->logica();			
			}

		$StrValore = " " . $retAIanalisi ." ";
	

	   $StrValoreDati = "<span> " .  $squadraAValo  ."  - ".   $squadraBValo  ."</span>"     ;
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
	$c100 =  array('Evento',' Data',' 2Click ',' 1 '	,' X '	,' 2 '	,' GG '	,' NG ',' UN25 ',' OV25 '	,' 1X '	,' 12 '	,' X2 '	,' Valore '	,'S',' Giocate-Vinte-Sconfitte'	);



	if ( $l =="scommesse30") { 

		$c100 =  array('Evento',' Data','Ore',' 2Click ',' 1 '	,' X '	,' 2 '	,' GG '	,' NG ',' UN25 ',' OV25 '	,' 1X '	,' 12 '	,' X2 '	,' Valore '	,'S','val'	,' Giocate-Vinte-Sconfitte');
		$l= "Pronostici Scelti con valore superiore a 10 !";
	}



	$this->table->set_heading($c100 );
	$this->table->set_template($template);
	$Scommesse=	$this->table->generate($new);
	$data['Scommesse'] = $Scommesse  ;
	$data['AllInfortmation'] = " da rivedere" ;

	$data['Scommessetesto'] =  " Analisi Automatica Dati AAD  "  ;

	$data['bredcrump']=   " ".   $limit  ."-". $l  . '';     

	//$this->load->view('scommesseView' ,  $data  );
	$this->load->view('/boot4/scommesseView' ,  $data  );

}

public function html_save_scommesse(){
	$this->load->database();
	$this->load->model('genius_model','genius');	
	$this->genius->RenameSchedine();
}	/*

		 Questa funzione aggiorna i dati della squara in modo di avere 
		 dei dati sempre precisi
		 chiama una procedura 

		 Array ( [0] => Array ( [Squadra] => Manchester United [giocate] => 0 [VittorieCasa] => 0 [vittorieFuori] => 0 [vittorieTotali] => 0 [PerseIncasa] => 0 [PerseFuoriCasa] => 0 [perse] => 0 [pareggiate] => 0 [Gol_Fatti] => [GolSubiti] => ) ) 

	*/
private function AggiornaSquadra($squadra){
	
	if (!strcasecmp($squadra,"Paris Saint" >= 0 )){ 	$squadra ="Paris SG"; 		}
	if (!strcasecmp(trim($squadra),"G/Osaka"))	  { 	$squadra ="G-Osaka"; $squadra1 ="G/Osaka";	}
	if (!strcasecmp(trim($squadra),"C/Osaka"))    { 	$squadra ="C-Osaka";	$squadra1 ="C/Osaka"; }
	if (!strcasecmp($squadra,"Yokohama"))       { 		$squadra ="Yokohama FC";	}
	if (!strcasecmp($squadra,"Lille"))      { 		$squadra ="Lilla";	}
	if (!strcasecmp($squadra,"Manchester United Fc")){	$squadra ="Manchester Utd";	}	
	if (!strcasecmp($squadra,"Real Betis")){	$squadra ="Betis";	} 
	if (!strcasecmp($squadra,"Varbergs Bois")){	$squadra ="Varbergs";	} 


	
		

	$dati = new stdClass;	  


	$dati->Nomesquadra ="xx";
	$dati->Giocate 		=0; // $sq1[0]['giocate'];
	$dati->Vittorie 	=0; // $sq1[0]['VittorieTotali'];
	$dati->Perse 		=0; // $sq1[0]['PerseTotali'];
	$dati->Perse 		=0; // $sq1[0]['PerseTotali'];
	$dati->Pareggiate	=0; // $sq1[0]['PerseTotali'];


	$dati->StatMediaGol =0; // $sq1[0]['StatMediaGol'];
	$dati->PuntiTotali	=0; //	$sq1[0]['PuntiTotali'];
	$dati->Nomesquadra 	="test"; // $squadra ;
	$dati->Potenza		=0 ; //	$sq1[0]['PuntiTotali'];	
	$dati->stat_over25  = 0;   // occhio il numero va da 1 a 10
	$dati->stat_golgol = 0;	// occhio il numero va da 1 a 10
	$dati->GolFatti =0;
	$dati->GolSubiti =0 ;

	$this->load->database();
	$this->load->model('scommesse_model','scommesse');	

	if (  strlen( $squadra ) > 3 ) {

		$sq1  =   $this->scommesse->proceduraCall( $squadra )  ; 

			$dati->Giocate 		= (double) $sq1[0]['giocate'];
			$dati->Vittorie 	= (double) $sq1[0]['VittorieTotali'];
			$dati->Perse 		= (double) $sq1[0]['PerseTotali'];
			$dati->StatMediaGol = (double) $sq1[0]['StatMediaGol'];
			$dati->PuntiTotali  = (double) $sq1[0]['PuntiTotali'];
			$dati->Nomesquadra 	= $squadra ;
			$dati->Last5  		= (double) $sq1[0]['Last5'];
			$dati->Last10 		= (double) $sq1[0]['Last10'];
			$dati->stat_over25  = round((double) $sq1[0]['stat10over']);   // occhio il numero va da 1 a 10
			$dati->stat_golgol 	= round((double) $sq1[0]['stat10gg']);	// occhio il numero va da 1 a 10
			$dati->GolFatti 	= (double) $sq1[0]['Gol_Fatti'];
			$dati->GolSubiti 	= (double) $sq1[0]['GolSubiti'];
			$dati->Potenza  	= (double) $sq1[0]['powerSquadra'];  // occhio in select NON in instert power

			$dati->Pareggiate  = $dati->Giocate - $dati->Vittorie - $dati->Perse ;
		}

		if (isset($squadra1)){

			$dati->Nomesquadra 	= $squadra1 ;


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
private	 function history()	 {
		 	
	$template = array(
	'table_open'            => '<table border="0" width="50%" id="tableScommesse" class="compact hover" >',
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

	tove Lo Habits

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


	/*
	
		Roma      03 April 2021 (Saturday)
		TODO:		coefficente d'errore ,   bias    w1* r1 + w2*r2 + bias + costo
	
		la squadra  A o B nelle ulitme 5  partie si  è comporta benissimmo  ottenenedo la bellezza di 15 incontri (AA)(BB) e nei ultimi 15 giorni Ae 03 April 2021 (Saturday)
			
	*/
		

	/*
	
		Roma      03 April 2021 (Saturday)
		TODO:		TOPTEAM
		la Squadra fa
		 parte di un gruppo di squadre che si chiama TOP Team  che vengono dati in automatico???? 100 punti
		in base i punti positivi che hanno ottenuto nella topteam. 

		update set valore =100   inner join 

		ma se pensi che questo valore puo essere innalzato o abbassato secondi i tuoi gusti in modo del tutto manuale
		il valore va da 1 a 100 , questo porta in su nella classifica  anche squadre dovresti farlo in manuale

		Questo power indica che la squadra ha già tutte le possibilità di vittoria

		se POwerA    powerAAA
		se PowerB	 powerBBB
		se si incontrano POwerAAA e PoweBBB  over 2.5 garantitioB
			
	*/	
	

	
	
$test = 0  ;

if ($test){ 

	
	echo "<span style='color:blue'>sqA partite giocate:" .$this->sqA_Giocate. "/sqA gol Sub: " . $this->sqA_GolSubiti . "/sqA gol Fatti:" . $this->sqA_GolFatti . "</span>";
	echo  "<br> <span style='color:green'>sqB partite giocate " . $this->sqB_Giocate. "/sqB gol Sub: " . $this->sqB_GolSubiti .  "/sqB gol fatti: " . $this->sqB_GolFatti ."</span>";


	echo "<br>SqA MediaGolFatti: "  . round ( $this->sqA_GolFatti /$this->sqA_Giocate ,3) ;
	echo "<br>SqA MediaGolSubiti: "  . round( $this->sqA_GolSubiti /$this->sqA_Giocate , 3) ;
	echo "sqA stat gol gol:" . round(  $this->sqA_statGolGol , 4) ; echo "<br>";
	echo "sqA stat over25  " . round(   $this->sqA_statOver25 ,4) ; echo "<br>";


	echo "<br>Sqb MediaGolFatti: " . round( $this->sqB_GolFatti / $this->sqB_Giocate ,3)  ;
    echo "<br>Sqb MediaGolSubiti: " .round($this->sqB_GolSubiti / $this->sqB_Giocate  ,3);
    echo "<br>";
    echo "sqB stat gol gol " . round(  $this->sqB_statGolGol , 4) ; 
    echo "sqB stat over25  " .  round(  $this->sqB_statOver25 ,4) ; 
    }

//	$sqA_future .= 	( $this->sqA_StatMediaGol>1.4)?  " Agol " : " aGG " ;
//	$sqB_future .= 	( $this->sqB_StatMediaGol>1.4)?  " Bgol " : " bGG " ;

   
    //  l 'indice Indcice gol fatti '   Italia =1.3 ;

        $l =  (isset($_GET['like']) )? 	$_GET['like']: "scommesse" ;				# code...

$region = null ;

        switch ($l) {
    		case '[Japan / J1]':
    			$region ="J1";
    			$indexItalia = 1.8 ; // Giappone , Germania, Italia 
    			$IndexGolFatti = 1.3 ; // Italia 
    			echo ">>Giappone ";
    			# code...
    			break;

    		case '[Italy / Serie A]':

    			$region ="SA";

    			$indexItalia = 1.4 ; // Giappone , Germania, Italia 
    			$IndexGolFatti = 1.3 ; // Italia 
    			echo "><Italia stat";
    			# code...
    			break;

    	   case '[Germany / Bunden]':
    	   		$region ="BU";
    				$indexItalia = 1.4 ; // Giappone , Germania, Italia 
    				$IndexGolFatti = 1.3 ; // Italia 
    				echo "><Germania statistic";
    				# code...
    				break;

    		case '[Italy / Serie B]':

    			$region ="SB";

    			$indexItalia = 1.4 ; // Giappone , Germania, Italia 
    			$IndexGolFatti = 1.3 ; // Italia 
    			echo "><Italia statB";
    			# code...
    			break;

    			

    		default:
    			$region = "default"; 
    			$indexItalia = 1.4 ; // Giappone , Germania, Italia
    			$IndexGolFatti = 1.3 ; // Italia 

    			# code...
    			break;
        }



	$ret  = NULL ; // array per le risposte
	$skip = TRUE ;

	$sqA_future = "" ;
	$sqB_future = "" ;
    
    /* TODO 
    
    devi fare questo  14:30 16 April 2021 (Friday) 
    Indice  indexGol fatti,   
    	
    
    */  


    $sqA_future .=  ( $this->sqA_Punti5 >=10)? "AA" :"";// 3 x 3 vittorie e 1 pareggio 1010
    $sqA_future .=  ( $this->sqA_Punti10 >=16 )? "A":""; // 3 x 3 vittorie e 1 pareggio 10
    $sqB_future .=  ( $this->sqB_Punti5 >8 )? "BB":"";// 3 x 3 vittorie e 1 pareggio 10
    $sqB_future .=  ( $this->sqB_Punti10 > 16 )? "B":"";// 3 x 3 vittorie e 1 pareggio 10

    $sqA_future.=  ( $this->sqA_Punti5 < 4)? "ZZA" :"";// meno di 1 partita vinta e 1 pareggio
    $sqA_future .=  ( $this->sqA_Punti10 < 7 )? "ZA":""; // meno di due partite vinte e un pareggio 4 punti nela prima 5
    $sqB_future .=  ( $this->sqB_Punti5 < 4)? "ZZB":"";// 3 x 3 vittorie e 1 pareggio 10
    $sqB_future .=  ( $this->sqB_Punti10 < 7)? "ZB":"";// 3 x 3 vittorie e 1 pareggio 10 


    $sqA_future =  (  $this->sqA_Potenza>90)? "PowerA" : $sqA_future ;
    $sqB_future =  (  $this->sqB_Potenza>90 )? "PowerB": $sqB_future ;
    

      

    															         // 1.4
	$sqA_check1  =	( ($this->sqA_GolFatti / $this->sqA_Giocate  ) > $indexItalia )? "GFa" : "NGFa" ;  /// 1.89	
	$sqB_check1  = 	( ($this->sqB_GolFatti / $this->sqB_Giocate  ) > $indexItalia )? "GFb" :"NotGFb"; 


	$sqA_check2  =	( ($this->sqA_GolSubiti / $this->sqA_Giocate ) > $indexItalia )? "GSa":"NGSa" ;   // 1.2 + basso + gol meno di 1 gol a partia
	$sqB_check2  = 	( ($this->sqB_GolSubiti / $this->sqB_Giocate ) > $indexItalia )? "GSb":"NotGsb" ;  //  .5 2 gol a 

	$sqA_check3  =	($this->sqA_statGolGol > 5 )? "HMediaGG_A":"LMediaGol_A";   // media gol alta o bassa  0 0  0 1 
	$sqB_check3  = 	($this->sqB_statGolGol > 5 )? "HMediaGG_B":"LMediaGol_B";

	$sqA_check4   =	($this->sqA_statOver25 > 5 )? "H_AOver25": "LOver25A"; 
	$sqB_check4   = ($this->sqB_statOver25 > 5 )? "H_BOver25": "LOver25B" ;	

	$sqA_check5 =	( ($this->sqA_PuntiTotali / $this->sqB_PuntiTotali) > 2  )?  "A_PuntiDOPPi" :"xxx" ; 
	$sqB_check5 =	( ($this->sqB_PuntiTotali / $this->sqA_PuntiTotali) > 2  )?  "B_puntiDoppi" :"xxx1";  



	$sqA_check6 =	( ($this->sqA_Pareggi  - $this->sqB_Pareggi) < 2  )?  "Pareggi" :"xxx" ; 
	$sqB_check6 =	( ($this->sqB_Pareggi - $this->sqA_Pareggi) < 2  )?   "Pareggi" :"xxx1";  



//	echo "puntitoto " . ($this->sqA_PuntiTotali / $this->sqB_PuntiTotali) ;
//	echo "puntitoto " .($this->sqB_PuntiTotali / $this->sqA_PuntiTotali) ;
	

	$sqA_mediaGolFatti=NULL ;
	$sqB_mediaGolFatti=NULL ;

	$sqA_mediaGolFatti = round ($this->sqA_GolFatti /$this->sqA_Giocate ,4) ;
	$sqB_mediaGolFatti = round( $this->sqB_GolFatti / $this->sqB_Giocate ,4) ;
	

	$squadrea =NULL  ;
	$squadrea =    ($sqA_mediaGolFatti <= 1.2)? "0":"1";
	$squadrea .=   ($sqB_mediaGolFatti <= 1.2)? "-0":"-1";


	if ($test )
	{
		

		echo "squadraA <br> <span style='color:blue'>".  $sqA_check1 ."/" .$sqA_check2 ."/" .$sqA_check3 ."/" .$sqA_check4 ."/" .$sqA_check5 ."</span>";
		echo  "squadraB <br> <span style='color:green'>" .$sqB_check1 ."/" .$sqB_check2 ."/" .$sqB_check3 ."/" .$sqB_check4 ."/" .$sqB_check5 ."</span>";
			/*la squadra B e piu forte della A con uno scarti di 3 partite vinte*/
				

		  

	}
	echo  "<br> squadraA <span style='color:blue' >" . $this->sqA_nomeSquadra . "</span>//" .  $sqA_future . "<br>";
	echo  "squadraB  <span style='color:green' >" . $this->sqB_nomeSquadra . "</span> " .  $sqB_future ;



	  	if ($sqA_future==="ZZZ" or $sqA_future==="ZZ"){

	  		$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "WinB");
	  	} 



	  	if ($sqB_future==="ZZZ" or $sqB_future==="ZZ"){

	  		$ret[]= array(  "segno"=>$this->segno1,	 "scelta" => "WinA");
	  	} 


	 if ($sqA_future==="AAA" or $sqA_future==="AA"){

	 			$ret[]= array(  "segno"=>$this->segno1,	 "scelta" => "WinAAA");
		 	}else if ( $sqA_future==="A") {

	 		$ret[]= array(  "segno"=>$this->segno1,	 "scelta" => "WinA");
	 	} 

	 

	 //	$ret[]= array(  "segno"=>10,	 "scelta" => "nulla");

	 

	 if ($sqB_future==="BBB" or $sqB_future==="BB"){	 
	 	$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "WinBBB");
	 	$squadrea = "0-2";

	 } else  if ($sqB_future==="B" ){
	 	$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "WinB");

	 	$squadrea = "0-1";

	  }else if ( $sqB_future ==="PowerB"){
	 	$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "PowerB");
	 } 
	 	
	
		
if ($sqA_future==="AAA" and $sqB_future==="BBB"){ 

	$ret = null ;	
	$ret[]= array(  "segno"=>$this->segnoOver25,	 "scelta" => "WinAAABBB");
	$skip =false  ;  // non eseguire il calcolo gol gol

} 	

if ($sqA_future==="PowerA"   ){
	$ret =null ; // caso specilael
	if ( $region==="J1"){ 

		$ret[]= array(  "segno"=>$this->segno1,	 "scelta" => "PowerA");

	} else 
	{
		$ret[]= array(  "segno"=>$this->segno1,	 "scelta" => "PowerA");


	}

}


if (  $sqB_future==="PowerB"){
	$ret =null ; // caso specilael
	if ( $region==="J1"){ 

		$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "PowerB");

	} else 
	{
		$ret[]= array(  "segno"=>$this->segno2,	 "scelta" => "PowerB");


	}

}



	// powerA e powerB

	if ($sqA_future==="PowerA" && $sqB_future==="PowerB"){
		$ret =null ; // caso specilael
		if ( $region==="J1"){ 
			$ret[]= array(  "segno"=>$this->segnoGG,	 "scelta" => "WinGGP3P3B");

		} else 
		{
			$ret[]= array(  "segno"=>$this->segnoOver25,	 "scelta" => "WinP3P3B");


		}

	}

	


	if (  $sqA_check4  ==="H_AOver25"  &&  $sqB_check4==="H_BOver25" )	{

		$ret[]= array(  "segno"=>$this->segnoOver25,	 "scelta" => "Over25");


	}


	if (  $sqA_check1  ==="GFa"  &&  $sqB_check1==="GFb" )	{

	
		$ret[]= array(  "segno"=>$this->segnoGG,  "scelta" => "1-1");

	}


	

	if (  $sqA_check3  ==="HMediaGG_A"  &&  $sqB_check3==="HMediaGG_B" )	{

		$ret[]= array(  "segno"=>$this->segnoGG,	 "scelta" => "GolGolGol");


	}
	



if ( $skip ) { 



	echo $squadrea;



	if ( $squadrea==="0-0"){
		
		$ret[]= array(  "segno"=>$this->segnox,	 "scelta" => "WinX");

	}
	if ( $squadrea==="1-0"){
		$ret[]= array(  "segno"=>$this->segnoNoGol,	 "scelta" => "NoGoal");


	}
	if ( $squadrea==="0-1"){
		$ret[]= array(  "segno"=>$this->segnoNoGol,	 "scelta" => "GoalNo");


	}
	if ( $squadrea==="1-1"){
		$ret[]= array(  "segno"=>$this->segnoGG,	 "scelta" => "GolGol");



	}
}



	
	if ( $sqA_check6 === "Pareggi" && $sqB_check6 === "Pareggi" )
	{

		$ret[]= array(  "segno"=>$this->segnox,  "scelta" => "WinX");


	}    

		//	var_export($ret); 19:1707 February 2021 (Sunday)
			 

					 /* continua e squadre con tanti pareggi  */
	if ( $this->segnox < 3 ) { 	$ret[]= array(  "segno"=>$this->segnox,	 "scelta" => "xfactor"  ); }
						

	if (isset($ret) ) {

			//	sort($ret); // lascia la doppia sort 
			//	arsort($ret);
			//	echo"<br>";
			//    echo $this->sqA_nomeSquadra;
				var_export($ret);


				
		//=   $ret[$x]['scelta'] ." " . $ret[$x]['segno']."</br>";
				return $this->converti($ret[0]['scelta']);

	}else{

		return $this->converti("***");
	}

									
				//	return  $this->converti(" *** ");	

				 
			}
	



private function converti($st){

	switch ($st) {


		


		case "GolGolGol":
		$StrValore = "<span class='eviAi'>GGA/GGB/Ov25</span>";
		break ;

		case "WinGGP3P3B":
		$StrValore = "<span class='eviAi'>GG/A3/B3</span>";
		break ;

		
		case "WinP3P3BJ1":
		$StrValore = "<span class='evi1'>DC12/A3/B3</span>";
		break ;


		case "WinP3P3B":
		$StrValore = "<span class='evi1'>Over25/A3/B3</span>";
		break ;


		case "Over25":
		$StrValore = "<span class='eviAi'>Over25/GG/AAA</span>";
		break ;
		case "Over25_B":
		$StrValore = "<span class='eviAi'>Over25/GG/BBB</span>";
		break ;
		
		
		case "1-2":
		$StrValore = "<span class='evi2'>over25 o 1-2</span>";
		break;
		
		case "PowerA":
		$StrValore = "<span class='evi2'>Power A</span>";
		break;

		case "PowerB":
		$StrValore = "<span class='evi3'>Power B</span>";
		break;

		case "xfactor":
		$StrValore = "<span class='evi6'>X Factor</span>";
		break;	

		case "WinAAA":
		$StrValore = "<span class='evi2'>AAA</span>";
		break;	

		case "WinA":
		$StrValore = "<span class='evi2'>A</span>";
		break;	
		case "WinBBB":
		$StrValore = "<span class='evi3'>BBB</span>";
		break;	
		case "WinB":
		$StrValore = "<span class='evi3'>B</span>";
		break;	
		
				
		case "GolGol":
		$StrValore = "<span class='evi3'>GolGol</span>";
		break;				
				
		case "WinAAABBB":
		$StrValore = "<span class='eviAi'>AAA/BBB Ov25</span>";
		break;	

		case "PWinAAABBB":
		$StrValore = "<span class='eviAi'>A3/B3 Ov25</span>";
		break;	
		
	
		case "WinAA":
		$StrValore = "<span class='eviAi'>Vittoria sq.A++ </span>";
		break ;
		
		case "WinBB":
		$StrValore = "<span class='evi2'>Vittoria sq.B++ </span>";
		break ;
		
		case "WinX":
		$StrValore = "<span class='eviAi'>Pari 0-0 / NG </span>";
		break ;

		case "NoGoal":
		$StrValore = "<span class='eviAi'>Pari 1-0 / NG </span>";
		break ;

		case "GoalNo":
		$StrValore = "<span class='eviAi'>Pari 0-1 / NG </span>";
		break ;

		
		case "***":
		$StrValore = "<span class='evi6'> AI nulla </span>";
		break ;
		default:
		$StrValore = " non trovato" . $st ;
		break;
	
} 

		return $StrValore;

		}


public  function Set_Analisi_A($sqa) {




	$this->sqA_Giocate 			= $sqa->Giocate;
	$this->sqA_GolFatti 		= $sqa->GolFatti ;
	$this->sqA_GolSubiti 		= $sqa->GolSubiti ;
	$this->sqA_nomeSquadra 		= $sqa->Nomesquadra;
	$this->sqA_Pareggi 			=$sqa->Giocate - $sqa->Vittorie  - $sqa->Perse;
	$this->sqA_Potenza 			= $sqa->Potenza ;
	$this->sqA_Punti10 			= $sqa->Last10 ;
	$this->sqA_Punti5 			=$sqa->Last5 ;
	$this->sqA_PuntiTotali 		=	$sqa->PuntiTotali;
	$this->sqA_sconfitte 		=  $sqa->Perse ;
	$this->sqA_statGolGol 		= $sqa->stat_golgol ;
	$this->sqA_StatMediaGol 	= $sqa->StatMediaGol;
	$this->sqA_statOver25 		= $sqa->stat_over25 ;
	$this->sqA_Vinte 			=  $sqa->Vittorie;

}

public  function Set_Analisi_B($sqb) {



	$this->sqB_Giocate 				=  $sqb->Giocate ;
	$this->sqB_GolFatti 			= $sqb->GolFatti ;
	$this->sqB_GolSubiti 			= $sqb->GolSubiti ;
	$this->sqB_nomeSquadra 			= $sqb->Nomesquadra;
	$this->sqB_Pareggi				=$sqb->Giocate -( $sqb->Vittorie + $sqb->Perse);
	$this->sqB_Potenza 				= $sqb->Potenza ;
	$this->sqB_Punti10				= $sqb->Last10 ;
	$this->sqB_Punti5 				=$sqb->Last5 ;
	$this->sqB_PuntiTotali			= $sqb->PuntiTotali;
	$this->sqB_sconfitte 			=  $sqb->Perse ;
	$this->sqB_statGolGol 			= $sqb->stat_golgol ;
	$this->sqB_StatMediaGol 		= $sqb->StatMediaGol;
	$this->sqB_statOver25 			= $sqb->stat_over25 ;
	$this->sqB_Vinte 				=  $sqb->Vittorie ;


}

public function Set_quote($quote) {

	$this->segno1 			= $quote->segno1;	
	$this->segnox 			= $quote->segnox;
	$this->segno2 			= $quote->segno2	;
	$this->segnoGG 			= $quote->segnoGG;
	$this->segnoNoGol 		= $quote->segnoNoGol;
	$this->segnoUO2 		= $quote->segnoUO2	;
	$this->segnoOver25  	= $quote->segnoUnder25	;
	$this->dc1x  			= $quote->dc1x 	;
	$this->dc2x 			= $quote->dc2x 	;
	$this->dc12 			= $quote->dc12 	;

}

}