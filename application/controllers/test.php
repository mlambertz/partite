<?php
//	$pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
	

$cerca ="27.09. 20:45
Venezia
Torino
1
1
(0)
(0)
26.09. 20:45
Napoli
Cagliari
2
0
(1)
(0)
26.09. 18:00
Lazio
Roma
3
2
(2)
(1)
26.09. 15:00
Empoli
Bologna
4
2
(2)
(1)
26.09. 15:00
Sassuolo
Salernitana
1
0
(0)
(0)
26.09. 15:00
Udinese
Fiorentina
0
1
(0)
(1)
26.09. 12:30
Juventus
Sampdoria
3
2
(2)
(1)
25.09. 20:45
Genoa
Verona
3
3
(0)
(1)
25.09. 18:00
Inter
Atalanta
2
2
(1)
(2)
25.09. 15:00
Spezia
Milan
1
2
(0)
(0)
";

//$x = str_replace(")" ,") /n" ,$cerca);
$x = str_replace("\n", "/", $cerca);


   var_export($x);