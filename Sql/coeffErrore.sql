SELECT if (vittoria = 'milan',3,if(vittoria="P",1,0)) as ris FROM schedine.RisDiretta where squadraA = "Milan" and data > "2020-09-01" ;
