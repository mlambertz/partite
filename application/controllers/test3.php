<?php



















	$evento= "[Italia / Serie A] Atalanta - Torino"; 

	$evento = "[Italia / Serie A] Sassuolo - Spezia";

	$evento = "[Italia / Serie B] Lecce - Ascoli"; 

//	$evento ="[Italia / Serie B] Monza - Empoli";

 $ShortEvento = str_replace("[Europa League / Europa League ]", "[EuropaLeague / EuropaLeague ] ", $evento);
	$ShortEvento = str_replace("[Champions League / Champions League]", "[ChampionsLeague / Champ ]", $ShortEvento);
	$ShortEvento = str_replace("[Svezia / Svezia I Div]", "[  AllSveskan ]", $ShortEvento);
	$ShortEvento = str_replace("[Italia / Serie A]", "[SA] ", $ShortEvento);
	$ShortEvento = str_replace("[Italia / Serie B]", "[SB] ", $ShortEvento);


	$ShortEvento = str_replace("[Spagna / Liga]", "[Liga]", $ShortEvento);

	$ShortEvento = str_replace("[Inghilterra / Premier League]", "[PL] ", $ShortEvento);
		$ShortEvento = str_replace("[Francia / Ligue 1]", "[ L1]", $ShortEvento);



	$value['evento']=$ShortEvento;

	$squadre = explode("-", $evento );	

	$string =$squadre[0];
	$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
	$replacement = '${3}';

	$squadraA = preg_replace($pattern, $replacement, $string);
			 
   //var_export($squadraA);

   //echo $ShortEvento;



   

   	if ( .4 < .6 ){

   		echo "true ";
   	} else 


   