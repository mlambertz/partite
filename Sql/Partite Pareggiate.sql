#partite che sono finite zero a zerseo squadra con piu pareggi bordeux e analisi delle partite 
SET @data := '2020-01-01';
SELECT @sqa:= squadraA , count(squadraB) as num  from RisDiretta as r
where (r.risA =0 and r.risB=0 and r.data > @data) group by r.squadraA having num > 2 
limit 1;
SELECT @sqa ;
select distinct * from RisDiretta as r where (r.squadraA= @sqa or r.squadraB = @sqa) and r.data > @data;


