update  pronostici set SquadraFuori = substring(evento,instr(evento,'-')+1 ) ;
update pronostici set SquadraHome =  mid( evento, instr(evento,']' )+1 , instr(evento," -")-instr(evento,"] " ))  ;

