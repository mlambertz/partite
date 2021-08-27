CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `Scontri_precedenti`(in SquadraA varchar(20) , in SquadraB varchar(20))
BEGIN



set @sqA :=SquadraA ;
set @sqB :=SquadraB;
SELECT 
    *
FROM
    schedine.RisDiretta
WHERE
    RisDiretta.squadraA = @sqA AND RisDiretta.data > 20200101
        AND RisDiretta.squadraB IN (SELECT             RisDiretta.squadraB        FROM
            RisDiretta        WHERE            RisDiretta.squadraA =  @sqB AND RisDiretta.data > 20200101) 
            
           UNION 
SELECT 
    *
FROM
    RisDiretta
WHERE
   ( RisDiretta.squadraA = @sqB AND RisDiretta.data > 20200101)  ;  
           

END