
#totale squadre con  finale 1 - 0 
SELECT  count(squadraA)  as  'tot' ,'finale 1/2/3 - 0 Casa' as tipo   FROM schedine.RisDiretta where  risA > 0 and risB =0 and Campionato = '[Svezia / AllSveskan]'
union 
#totale squadre con  finale 0 - 2
SELECT  count(squadraA) , 'finale risa =0  - 1/2/3 FC '  FROM schedine.RisDiretta where  risA = 0 and risB > 0 and Campionato = '[Svezia / AllSveskan]'
union
#totale squadre con  finale 1 - 1 
SELECT  count(squadraA) , 'ris > 0 e ris b > 0 ' FROM schedine.RisDiretta where  risA > 0 and risB > 0 and Campionato = '[Svezia / AllSveskan]'
union
SELECT  count(squadraA) ,'risultati > di 2 ' FROM schedine.RisDiretta where  risA > 1 and risB > 1 and Campionato = '[Svezia / AllSveskan]'
union
select count(squadraA) , 'risultati a zero a zero' FROM schedine.RisDiretta where risA =0 and risB =0  and Campionato = '[Svezia / AllSveskan]'
union
select count(squadraA) , 'risultati a pareggi' FROM schedine.RisDiretta where risA =risB   and Campionato = '[Svezia / AllSveskan]'
union
select count(squadraA) , 'risultati a zero a o b' FROM schedine.RisDiretta where risA =0    and Campionato = '[Svezia / AllSveskan]'
union
select count(squadraA) , 'Totali eventi' FROM schedine.RisDiretta where Campionato = '[Svezia / AllSveskan]'
