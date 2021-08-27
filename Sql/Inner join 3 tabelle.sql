  
  
  #quando hai le join  non sai mai quale voce è doppia , in più tabelle usa sempre gli alias
  
  select distinct pronostici.note,
 pronostici.evento as evento  ,
 pronostici.data ,
 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 ,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  ,  pronostici.evento as  valore  , icon  , segnoUnder25,segnoUO2 ,analisi.calcolo   from   schedine.pronostici  
 left  JOIN  schedine.Genius ON pronostici.note = Genius.evento  
 right  join  schedine.analisi on  pronostici.note = analisi.note 
 where analisi.calcolo =1000 and         pronostici.data < curdate()    AND  pronostici.data < DATE_ADD(CURDATE(), INTERVAL 10 DAY )  order by  pronostici.data asc    