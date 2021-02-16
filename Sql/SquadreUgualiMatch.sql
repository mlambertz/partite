set @sqA :="Roma" ;
set @sqB :="Juventus";
SELECT 
    *
FROM
    schedine.RisDiretta
WHERE
    RisDiretta.squadraA = @sqA AND RisDiretta.data > 20200901
        AND RisDiretta.squadraB IN (SELECT             RisDiretta.squadraB        FROM
            RisDiretta        WHERE            RisDiretta.squadraA =  @sqB AND RisDiretta.data > 20200101) 
            
           UNION 
SELECT 
    *
FROM
    RisDiretta
WHERE
   ( RisDiretta.squadraA = @sqB AND RisDiretta.data > 20200901) ORDER BY squadraB desc ;  
           