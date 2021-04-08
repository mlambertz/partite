<?php
//	$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
	

	//	var_dump($SquadraPower);
$uno =1000 ;
$id=9 ;
	$sql  =" update  pronostici set note = {$uno}  where note={$id} ;
			update  analisi set note = {$uno}   where note={$id} ;
			update  Genius set note = {$uno}	  where note={$id}: 

			   ";


$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';

$pattern = '/\[(\w*)/i';

    $pattern = '/\[\s(\w*)\s. (\w).(\w*) /i';			 

echo 		 preg_match($pattern, '[ Italia / Serie A ]'  )  ;




