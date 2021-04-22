<?php




   function SquadraNome($sqa)
				{

					$chech[]= ['squadra'=>'Tottenham Hotspur Fc'	,	'nome'=> 'Tottenham']; 
					$check[] = ['squadra'=>'Ascoli Calcio 1898 Fc'	,	'nome'=>  'Ascoli'];    
					$check[] = ['squadra'=>'Atalanta Bc'	,	'nome'=>     'Atalanta']; 
					$check[] = ['squadra'=>'Bologna Fc 1909'	,	'nome'=>     'Bologna'];  
					$check[] = ['squadra'=>'Chievo Verona'	,	'nome'=>      'Chievo'];
					$check[] = ['squadra'=>'Delfino Pescara 1936'	,	'nome'=>'Pescara'];      
					$check[] = ['squadra'=>'Fc Inter Milano'	,	'nome'=>     'Inter'];  
					$check[] = ['squadra'=>'Hellas Verona'	,	'nome'=>     ' Verona'];  
					$check[] = ['squadra'=>'Ifk Goteborg'	,	'nome'=>' Göteborg'];
					$check[] = ['squadra'=>'Ifk Norrkoping Fk'	,	'nome'=>'Norrkoping'];
					$check[] = ['squadra'=>'Juventus Fc'	,	'nome'=>     'Juventus'];  
					$check[] = ['squadra'=>'Manchester City Fc'	,	'nome'=>'Manchester City'];   
					$check[] = ['squadra'=>'Manchester United'		,'nome'=> 'Manchester Utd'];     
					$check[] = ['squadra'=>'Parma Calcio 1913'	,	'nome'=>        'Parma'];
					$check[] = ['squadra'=>'Perugia Calcio Spa'		,'nome'=>     'Perugia'];   
					$check[] = ['squadra'=>'Real Valladolid'	,	'nome'=> ' Valladolid'];      
					$check[] = ['squadra'=>'Sheffield United'	,	'nome'=> ' Sheffield Utd'];
					$check[] = ['squadra'=>'Ss Lazio'	,	'nome'=> ' Lazio']; 
					$check[] = ['squadra'=>'Torino Fc'	,	'nome'=>     ' Torino']; 
					$check[] = ['squadra'=>'Varbergs Bois Fc'	,	'nome'=>'Varbergs'];
					$check[] = ['squadra'=>'Virtus Entella'		,'nome'=>        ' Entella'];    
					$check[]= ['squadra'=>'Ac Monza'	,	'nome'=>'Monza'];
					$check[]= ['squadra'=>'Arminia Bielefeld'	,	'nome'=>'Bielefeld'];
					$check[]= ['squadra'=>'As Monaco Fc'	,	'nome'=>  ' Monaco'];
					$check[]= ['squadra'=>'Athletic Bilbao'	,	'nome'=>   ' Ath. Bilbao'];  
					$check[]= ['squadra'=>'Atletico Madrid'	,	'nome'=>' Atl. Madrid'];
					$check[]= ['squadra'=>'Augsburg'	,	'nome'=>'Augusta'];
					$check[]= ['squadra'=>'Bayer Leverkusen'	,	'nome'=>'Leverkusen'];
					$check[]= ['squadra'=>'Bologna Fc'	,	'nome'=>'Bologna'];
					$check[]= ['squadra'=>'Borussia Dortmund'	,	'nome'=>'Dortmund'];
					$check[]= ['squadra'=>'Borussia Monchengladbach'	,	'nome'=>'Monchengladbach'];
					$check[]= ['squadra'=>'Consadole Sapporo'	,	'nome'=>'Sapporo'];
					$check[]= ['squadra'=>'Deportivo Alaves','nome'=>'Alaves'];
					$check[]= ['squadra'=>'Digione Fco','nome'=>   'Dijon'];
					$check[]= ['squadra'=>'Digione','nome'=>   'Dijon'];

					$check[]= ['squadra'=>'Eintracht','nome'=>'Francoforte'];
					$check[]= ['squadra'=>'Espanyol Barcellona','nome'=>    'Espanyol'];
					$check[]= ['squadra'=>'Espanyol Barcellona','nome'=>'Espanyol'];
					$check[]= ['squadra'=>'Everton FC','nome'=>'Everton'];
					$check[]= ['squadra'=>'Falkenbergs Ff','nome'=>'Falkenbergs'];
					$check[]= ['squadra'=>'Hertha Berlino','nome'=>'Hertha'];
					$check[]= ['squadra'=>'Ik Sirius Fk','nome'=>'Sirius'];
					$check[]= ['squadra'=>'Kalmar Ff','nome'=> 'Kalmar'];
					$check[]= ['squadra'=>'Lipsia','nome'=>'RB Lipsia'];
					$check[]= ['squadra'=>'Losc Lille','nome'=>'Lilla'];
					$check[]= ['squadra'=>'Lr Vicenza','nome'=>'Vicenza'];
					$check[]= ['squadra'=>'Mainz','nome'=>'Magonza'];
					$check[]= ['squadra'=>'Malmo Ff' ,'nome'=> 'Malmo FF'];					
					$check[]= ['squadra'=>'Sheffield United Fc','nome'=>'Sheffield Utd'];
					$check[]= ['squadra'=>'Manchester United Fc','nome'=>'Manchester Utd'];
					$check[]= ['squadra'=>'Nagoya Grampus','nome'=>' Nagoya'];
					$check[]= ['squadra'=>'Ogc Nizza','nome'=>'Nizza '];
					$check[]= ['squadra'=>'Olympique Marsiglia','nome'=>'Marsiglia'];
					$check[]= ['squadra'=>'Orebro' ,'nome'=>   'Örebro'];
					$check[]= ['squadra'=>'Ostersunds Fk','nome'=>'Östersunds'];
					$check[]= ['squadra'=>'Paris Saint germain Fc','nome'=>'Paris SG'];

					$check[]= ['squadra'=>'Paris Saint germain' ,'nome'=>'Paris SG'];

					$check[]= ['squadra'=>'Paris Saint/germain' ,'nome'=>'Paris SG'];

					$check[]= ['squadra'=>'Parma Calcio','nome'=>'Parma'];
					$check[]= ['squadra'=>'Rc Strasbourg Alsace','nome'=>'Strasburgo'];
					$check[]= ['squadra'=>'Real Betis','nome'=>'Betis'];
					$check[]= ['squadra'=>'Real Valladolid','nome'=>'Valladolid'];
					$check[]= ['squadra'=>'Reggina 1914','nome'=>'Reggina'];
					$check[]= ['squadra'=>'Saint Etienne','nome'=>'St. Etienne '];
					$check[]= ['squadra'=>'Schalke 04','nome'=>'Schalke'];
					$check[]= ['squadra'=>'Sheffield United','nome'=>'Sheffield Utd'];
					$check[]= ['squadra'=>'Spezia Calcio' ,'nome'=>'Spezia'];
					$check[]= ['squadra'=>'Stade Rennes Fc','nome'=>'Rennes'];
					$check[]= ['squadra'=>'Tottenham Hotspur Fc','nome'=>'Tottenham'];
					$check[]= ['squadra'=>'Urawa Red Diamonds','nome'=>'Urawa'];
					$check[]= ['squadra'=>'Vegalta Sendai','nome'=>'Vegalta Sendai'];
					$check[]= ['squadra'=>'Vissel Kobe','nome'=>'Kobe'];
					$check[]= ['squadra'=>'Werder Brema','nome'=>'Brema'];
					$check[]= ['squadra'=>'Wolverhampton','nome'=>'Wolves'];

					$check[]= ['squadra'=>'Yokohama Marinos','nome'=>'Yokohama M.'];
					$check[]= ['squadra'=>'Everton Fc','nome'=>'Everton'];
					$check[]= ['squadra'=>'Newcastle United Fc','nome'=>'Newcastle'];
					$check[]= ['squadra'=>'Bayern Monaco','nome'=>'Bayern'];

					$check[]= ['squadra'=>'Kashiwa Reysol','nome'=>'Kashiwa'];
					$check[]= ['squadra'=>'Kashima Antlers','nome'=>'Kashima'];
					$check[]= ['squadra'=>'Urawa Red Diamonds','nome'=>'Urawa'];
					$check[]= ['squadra'=>'Shimizu Spulse','nome'=>'Shimizu'];
					$check[]= ['squadra'=>'Shimizu S/pulse','nome'=>'Shimizu'];

					$check[]= ['squadra'=>'Sanfrecce Hiroshima','nome'=>'Hiroshima'];						
					$check[]= ['squadra'=>'Shonan Bellmare','nome'=>'Shonan'];			

					$check[]= ['squadra'=>'Oita Trinita','nome'=>'Oita'];			
					$check[]= ['squadra'=>'Gamba Osaka','nome'=>'G/Osaka']; // occhio al trattino è separatore
					$check[]= ['squadra'=>'Cerezo Osaka','nome'=>'C/Osaka']; // occhio al trattino C-Osaka in chek

					$check[]= ['squadra'=>'Yokohama','nome'=>'Yokohama FC'];

					$check[]= ['squadra'=>'Lille','nome'=>'Lilla'];					
					$check[]= ['squadra'=>'Aik','nome'=>'AIK Stockholm'];			
					$check[]= ['squadra'=>'Eintracht Francoforte','nome'=>'Francoforte'];
					$check[]= ['squadra'=>'Vicenza','nome'=>'L.R. Vicenza'];
					$check[]= ['squadra'=>'West Ham United Fc','nome'=>'West Ham'];
					$check[]= ['squadra'=>'Porto','nome'=>'FC Porto'];





					
					  
					$squad = "non trovato";			

					foreach($check as $team ){

					//echo $sqa  ;
						if( strcmp( $team['squadra']  ,  $sqa )== 0)  {			
								$squad =  $team['nome'];					
						
								echo "Modificato:" . $squad . "</br>";

								return $squad ;

						} 

					}
						
					return $squad  ;

		}

	//	echo SquadraNome("Porto");


		

$sqA_future_GG =	( 4 > 1.5 )? 5 : 0 ;  /// 1.89
$sqA_future_GG =	( 4  > 1.5 )? 1 : 2 ;  /// 1.89

echo $sqA_future_GG ;

