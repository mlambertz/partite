#SELECT Giornata ,if(risA>0 and risB>0,"golgol",null ) as golgol FROM schedine.RisDiretta where Campionato like "%Japan %" and data > '2020-02-01' group by Giornata ,data, risA ,risB;

#SELECT Giornata , if((risA+ risB)> 2,"over25",null ) as ov25  ,if(risA>0 and risB>0,"golgol",null ) as golgol,risA,risB, squadraA,squadraB ,data  FROM schedine.RisDiretta where Campionato like "%Serie A%"  and  (SquadraA = "Roma"  or SquadraB= "Roma") and data > '2020-08-01' group by Giornata,data,squadraA ,squadraB, risA ,risB;

drop table  StatisticheSQ ;
commit;
set @sq:="Magonza";
set @camp :="Serie A" ;
commit ;
create temporary table StatisticheSQ select Giornata , if((risA+ risB)> 2,"over25",null ) as ov25  ,if(risA>0 and risB>0,"golgol",null ) as golgol,risA,risB, squadraA,squadraB ,data  FROM schedine.RisDiretta where  data > '2020-09-01'  group by Giornata,data,squadraA ,squadraB, risA ,risB having `squadraA` like concat("%",@sq,"%")   or `squadraB` like concat("%",@sq, "%" ) ;


set @totStatiche :=100 ;
select count(data) into @totStatiche from StatisticheSQ ;
select count(data) into @totStaticheOver25 from StatisticheSQ where ov25 ="over25"  ;
select count(data) into @totStaticheGolGol from StatisticheSQ where golgol ="golgol"  ;
select  @totStatiche ,@totStaticheGolGol,@totStaticheOver25 ,  (10 / @totStatiche * @totStaticheGolGol) as GolGol ,(10 / @totStatiche * @totStaticheOver25) as over25   ;

select  * from StatisticheSQ ;


