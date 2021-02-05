CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `PronosticiDC`()
BEGIN
drop view if exists good ;
create view  good  as 
select * FROM schedine.pronostici where dc1x between 1  and 2  or dc12 between 1 and 2 or dc2x between 1 and 2  
union 
select * from schedine.pronostici where segnoGG between 1 and 2 
union 
select * from schedine.pronostici where segnoNG between 1 and 2 ; 


END