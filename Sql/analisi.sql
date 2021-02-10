
/*son gli eventi con l'indice piu alto */

SELECT 
    *   
FROM
    schedine.Genius
        INNER JOIN
    schedine.pronostici ON pronostici.idnew_table = Genius.id_pronostici
    where pronostici.data => now()  order by Genius.add desc limit 6
    








/*
        squadre che sono ad 1.40 poco sicure e 1.70   stanno  nel campionato 
        italiano tutte al 1 e leggermente su X

*/

SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Altro,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno1 >1.40 and  pronostici.segno1 < 1.70  AND evento LIKE '%Ita%'


;

/*

*/

SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno1 >=1.70 and  pronostici.segno1 <= 2.73  AND evento LIKE '%Ita%'


;
---------------------------- 

sommatoria gol



SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
         SquadraA + SquadraB   as Over 
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno1 >=1.70 and  pronostici.segno1 <= 2.73  AND evento LIKE '%Ita%'


;





/*  */


SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
      if (    SquadraA + SquadraB > 2 ,'over' , 'under'  ) as Over 
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno1 >=1.70 and  pronostici.segno1 <= 2.73  AND evento LIKE '%Ita%'


;

/*Union devono essere uguali i campi */




SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
      if (    SquadraA + SquadraB > 2 ,'over' , 'under'  ) as Over 
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
   pronostici.segno2 >=1.60 and  pronostici.segno2 <= 1.69  AND  evento LIKE '%Italia%' 
   
 union 
 
SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
      if (    SquadraA + SquadraB > 2 ,'over' , 'under'  ) as Over 
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
   pronostici.segno1 >=1.60 and  pronostici.segno1 <= 1.69  AND  evento LIKE '%Italia%' 





   *****************************vari


   SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
      if (    SquadraA + SquadraB > 2 ,'over' , 'under'  ) as Over ,
      
      SquadraA + SquadraB as Pari 
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno1 between 2.5  and 2.65      and  pronostici.segno2 between  2.6 and 3  AND evento LIKE '%Ita%'


*************roma 27 nov 2017



SELECT 
    evento,
    pronostici.data,
    segno1,
    segnox,
    segno2,
    SquadraA,
    SquadraB,
    IF(SquadraA > SquadraB, '1', 'altro') AS Risultato,
    IF(SquadraA > 0 AND SquadraB > 0,
        'Gol',
        'No gol') as RealtaGol ,
        
      if (    SquadraA + SquadraB > 2 ,'over' , 'under'  ) as Over ,
      
      SquadraA + SquadraB as Pari ,
      segno1 + segnox +segno2 as tot
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table
WHERE
    pronostici.segno2 between 1.4  and 1.7 and  evento LIKE '%%'


************ zona pareggi



SELECT  count(segnox) as seg , segnox
      
FROM
    schedine.pronostici
        INNER JOIN
    schedine.Risutalti ON pronostici.idnew_table = Risutalti.idnew_table


WHERE
   SquadraA = SquadraB

group by segnox asc 

'10', '3.25'
'9', '3.35'
'9', '3.5'
'7', '3.45'
'7', '3.7'
'7', '3.2'
'7', '3.15'
'6', '3.4'
'6', '3.75'
'6', '3.3'
'6', '3.6'
'5', '4.1'
'5', '3.55'
'5', '4'
'4', '3.65'
'3', '5.25'
'3', '4.75'
'3', '4.6'
'2', '4.85'
'2', '3'
'2', '6.75'
'2', '4.15'
'2', '3.85'
'1', '5'
'1', '3.95'
'1', '4.4'
'1', '4.25'
'1', '3.1'
'1', '4.55'
'1', '9.5'
'1', '6.1'
'1', '12'
'1', '11'
'1', '3.8'
'1', '5.75'
'1', '3.9'
'1', '8.5'
'1', '7.8'
'1', '4.95'
'1', '5.9'
'1', '5.35'



