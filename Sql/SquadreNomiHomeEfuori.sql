  
 CREATE  temporary    table mk as  select evento   from pronostici  
  where   pronostici.data > now()   ;
  
  select evento, 
  substring(evento,instr(evento,'-')+1 ) as f ,
  substring(evento,instr(evento,']')+1) as  m   ,
  REGEXP_SUBSTR(evento, '].+[a-z]+..* [-]') as fg ,
    REGEXP_SUBSTR(evento, '] ..+ [-]')as r  , 
  substring(evento, instr(evento,']')+1 ,  length(evento) - instr(evento,'-')  ) as df 
  from mk ;