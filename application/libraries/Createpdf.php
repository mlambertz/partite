<?php 
    class Createpdf{



    public function test($dati){

        echo $dati->customer->CUSTOMER_CODE;

    }

    public function index($dati){


      $CI =& get_instance();

        $CI->load->library('/fpdf/pdf'); // Load library\
       $CI->pdf->fontpath =  APPPATH.'/libraries/fpdf/font/'; // Specify font folder
       
        
        $CI->pdf->SetLeftMargin(3);
        $CI->pdf->SetRightMargin(3);
        $CI->pdf->SetTopMargin(3);

       // $pdf = $pdf ;
        $CI->pdf->AddPage();
        $this->header($CI->pdf);
        $CI->pdf->SetFont('Arial','B',16);
        $CI->pdf->SetTextColor(255,0,0);
        $CI->pdf->Image('./assets/images/img_pdf/vodafone.jpg',60,90,-400);
        $CI->pdf->Ln(130);
        $CI->pdf->Cell(190,2,'Reportistica KPI sui Servizi offerti al Cliente',0,0,'C');
        $CI->pdf->Ln(45);
        $CI->pdf->Cell(190,2, $dati->customer->RAGIONE_SOCIALE  ,0,1,'C');
        $CI->pdf->Ln(10);
        $CI->pdf->Cell(190,2,'Codice Cliente: ' .$dati->customer->CUSTOMER_CODE ,0,1,'C');


        $CI->pdf->Ln();
        $CI->pdf->SetDrawColor(255,0,0);
        $CI->pdf->Rect(20, 190, 170, 30);
        $link = $this->Indice($CI->pdf, $dati);
        $this->Note_informative($CI->pdf ,$dati );
        $this->ReportingResult($CI->pdf, $dati );
        $this->ticket($CI->pdf, $dati );


        // indice
        $CI->pdf->AliasNbPages();
        $this->footer($CI->pdf);

        $CI->pdf->Output('I','report_'.$dati->customer->CUSTOMER_CODE.'.pdf');
    }

    public function Indice($pdf, $dati){
        
         $pdf->AddPage();
         $pdf->SetFont('Arial','B',12);
         $pdf->SetTextColor(0,0,0);
    
         $pdf->Cell(40,10,'Indice',0,1,'L');
    
         $pdf->SetFont('Arial','I',10);
    
         $link = $pdf->AddLink();
         $pdf->Cell(180,8,'1. Customer\'s information notes',0,1,'L',FALSE,1);
         
         $contaService = count($dati->services);
    
             for ($i=0; $i < $contaService ; $i++) {
                 $link = $pdf->AddLink();
                 $pdf->Cell(180,8,2+$i.'. '.$dati->services[$i]->DESCRIPTION,0,1,'L',FALSE,$i+3);
     
             }
            
         $link = $pdf->AddLink();

         $pdf->Cell(180,8,2+$contaService.'. Tickets',0,1,'L',FALSE,2);
    
         $this->footer($pdf );
    
         return $link  ;

    }

    public function Note_informative($pdf, $dati){

        $pdf->AddPage();

        $pdf->SetFont('Arial','B',16);
        $pdf->SetTextColor(255,0,0);
        $pdf->Cell(40,10,'Customer\'s information notes: ' ,0,1,'L');
        $pdf->Cell(40,10, $dati->customer->RAGIONE_SOCIALE . " - ". $dati->customer->CUSTOMER_CODE ." ",0,1,'L');
        $pdf->SetLink(1);

        $pdf->Ln();

        $pdf->SetTextColor(0,0,0);
        $pdf->SetFont('Arial','UB',14);

        $pdf->Cell(40,12,'Reference period: '. $dati->customer->Fromdate . ' - ' .  $dati->customer->Todate.'' ,0,0,'L');
        $pdf->SetFont('Arial','B',16);

        #todo  data inizio e data fine

    //    $pdf->Cell(40,12,  $dati->customer->Fromdate . ' - ' .  $dati->customer->Todate .' ',0,1,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',14);
        $pdf->SetTextColor(255,0,0);

        $pdf->Ln();
        $pdf->Cell(40,7,'Services ',0,1,'L');

        $pdf->SetTextColor(0,0,0);


        $pdf->SetFont('Arial','',12);

        $pdf->Cell(140,14,'The following services are installed at customer\'s site',0,1,'L');

        $pdf->SetDrawColor(255,0,0);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFillColor(255,0,0);


        $head = array('SERVICE','ACCOUNT', 'CITY','ADDRESS' );
        $data = null ;

        $contaService = count( $dati->customerBooklet);

        for ($i=0; $i < $contaService ; $i++) {
            $data[] = array($dati->customerBooklet[$i]->SERVIZO, $dati->customerBooklet[$i]->ACCOUNT, $dati->customerBooklet[$i]->CITTA, $dati->customerBooklet[$i]->INDIRIZZO);

        }

        $this->FancyTable4($head,$data,$pdf,'x');
        $this->footer($pdf);

    }

    public function ReportingResult($pdf ,$dati){
                    
         $pdf->AddPage('L','A4');
         $pdf->SetFont('Arial','B',13);

         $pdf->SetTextColor(255,0,0);

          // Index del sommario
          // $pdf->SetLink(6);

          $pdf->SetLineWidth(.3);
          $pdf->SetDrawColor(255,0,0);
          // $pdf->Rect(10,21, 190, 7); // rettangolo
          $pdf->SetFont('Arial','B',10);
          $pdf->SetTextColor(255,0,0);


          //  $pdf->Cell(40,10,'CDA-Gold',0,1,'L');
          $pdf->SetTextColor(255,0,0);
          $pdf->SetFont('Arial','B',10);

          //   $pdf->Cell(40,10,'Reporting result: ' . $dati->services[1]->NAME.' for customer '  ,1,1);


           $foto_pos[0]= array ('x'=>'0','y'=>'20','w'=> '131','h'=> '87');// x,  y, w, h
           $foto_pos[1]=array ('x'=>'160','y'=>'20','w'=> '131','h'=> '87');
           $foto_pos[2]=array ('x'=>'10','y'=>'120','w'=> '131','h'=> '87');
           $foto_pos[3]=array ('x'=>'160','y'=>'120','w'=> '131','h'=> '87');
            
           $k =0 ;           
           $img =0;

           foreach ($dati->services as $key => $value){
                
           $pdf->SetLink(3+$k);

           $pdf->Cell(290,7,'Reporting result: ' . $dati->services[$k]->DESCRIPTION.' for customer '  .$dati->customer->CUSTOMER_CODE,1,1);
                
           $contaServices = count( $dati->services );

           $contaRules = count( $dati->services[$k]->rules );
                     
           $url ="";
            
           for ($i=0; $i < $contaRules ; $i++) {
                $url  =  $dati->services[$k]->rules[$i]->highchartsData->fileImg ;

                if ($img  == 4 ){
                    $pdf->AddPage('L','A4');
                    $img=0; //reset
                    }
                $pdf->Image( $url ,$foto_pos[$img]['x'] , $foto_pos[$img]['y'], $foto_pos[$img]['w'], $foto_pos[$img]['h']);
                
                $img++;
                    
            }
                $k++;
                
                if ($contaServices != $k) {
                    $pdf->AddPage('L','A4');
                    $img=0;   
                }

            }


            // $this->footerLandscape($pdf );

        }


        public function ticket($pdf, $dati){

        $pdf->AddPage('L','A4');
        $pdf->SetFont('Arial','B',16);
        $pdf->SetTextColor(255,0,0);
        $pdf->Cell(40,10,'Tickets' ,0,1,'L');
        $pdf->SetLink(2);
        
        // $head = array('TICKET_ID','IMPACT ON SERVICE', 'SERVICE MACROAREA','TROUBLE DESCRIPTION', 'REAL ANSWERED CODE', 'TROUBLE START DATE TIME', 'TT OPENING DATE TIME', 'TROUBLE RESOLUTION DATE TIME', 'TT ANSWERED DATE TIME', 'LINK ACCOUNT', 'ADDRESS COUNTRY', 'TOWN' );
        $head = array('TICKET_ID','IMPACT ON SERVICE', 'SERVICE MACROAREA','TROUBLE DESCRIPTION', 'REAL ANSWERED CODE', 'TROUBLE START', 'TT OPENING', 'RESOLUTION', 'TT ANSWERED', 'LINK ACCOUNT', 'ADDRESS', 'TOWN' );
        $data = null ;
        
        $contaTicket = count($dati->tickets);
        
        for ($i=0; $i < $contaTicket ; $i++) {
            // if ($dati->tickets[$i]->TROUBLE_DESCRIPTION == 'CD Portal Automatico') {
                // $pdf->SetTextColor(0,255,0);                
            // } else {
                // $pdf->SetTextColor(255,0,0);
            // }
            $data[] = array($dati->tickets[$i]->TICKET_ID, $dati->tickets[$i]->IMPACT_ON_SERVICE, $dati->tickets[$i]->SERVICE_MACROAREA, utf8_decode($dati->tickets[$i]->TROUBLE_DESCRIPTION), $dati->tickets[$i]->REAL_ANSWERED_CODE, $dati->tickets[$i]->TROUBLE_START_DATE_TIME, $dati->tickets[$i]->TT_OPENING_DATE_TIME, $dati->tickets[$i]->TROUBLE_RESOLUTION_DATE_TIME, $dati->tickets[$i]->TT_ANSWERED_DATE_TIME, $dati->tickets[$i]->LINK_ACCOUNT, $dati->tickets[$i]->ADDRESS_COUNTRY, $dati->tickets[$i]->TOWN);  
            }
        
        $this->FancyTable12($head,$data,$pdf,'x');
        // $pdf->SetAutoPageBreak('on',1);
        $this->footerLandscape($pdf);
        
    }


    /*
        Disponibilita del servizio
    */


      // More methods goes here



            /*
            *   Michael Lambertz.
                Commento : Converte i caratteri speciali accenti in caratteri compatibili con il pdf.
            *
            *
            *    Data : 8/1/2016
            */

        public function converter($str){

            $str = iconv('UTF-8', 'windows-1252', $str);

            return $str ;
        }

        public function header($pdf)
        {
     // Logo

        // Arial bold 15
            $pdf->SetFont('Arial','B',15);
        // Move to the right
            $pdf->Cell(80);
        // Title
            $pdf->Cell(30,10,'',0,0,'C');
        // Line break
            $pdf->Ln(20);

        }

        public function footer($pdf )
        {

        // Position at 1.5 cm from bottom
            $pdf->SetY(-22);
            $pdf->Image('./assets/images/img_pdf/vodafone.gif',3,270,-200,-200);
        // Arial italic 8
            $pdf->SetFont('Arial','B',9);
            $pdf->SetTextColor(0,0,0);
        // Page number
            $pdf->Cell(0,1,'                 SLA REPORTING  ',0,0,'L');

            $pdf->Cell(0,1,'  Pagina '.$pdf->PageNo().'/{nb}',0,0,'R');
        }
        
        public function footerLandscape($pdf )
        {

        // Position at 1.5 cm from bottom
            $pdf->SetY(-22);
            $pdf->Image('./assets/images/img_pdf/vodafone.gif',3,183,-200,-200);
        // Arial italic 8
            $pdf->SetFont('Arial','B',9);
            $pdf->SetTextColor(0,0,0);
        // Page number
            $pdf->Cell(0,1,'                 SLA REPORTING  ',0,0,'L');

            $pdf->Cell(0,1,'  Pagina '.$pdf->PageNo().'/{nb}',0,0,'R');
        }

    // Better table
        function ImprovedTable($header, $data, $pdf)
        {

            $pdf->SetTextColor(0);
        // Column widths
            $w = array(49, 49, 49, 49);
        // Header

            $pdf->SetLineWidth(.3);
            $pdf->SetDrawColor(0,0,0);
         // Color and font restoration
            $pdf->SetFillColor(132,132,132);
            $pdf->SetTextColor(255,255,255);

            for($i=0;$i<count($header);$i++)
                $pdf->Cell($w[$i],7,$header[$i],1,0,'L',true);
            $pdf->Ln();

           // Color and font restoration
            $pdf->SetTextColor(0);
            $pdf->SetFont('');
        // Data
            foreach($data as $row)
            {
                $pdf->Cell($w[0],6,$row[0],'1');

            }
        // Closing line
      //  $pdf->Cell(array_sum($w),0,'','T');
            $pdf->Ln();
        }

        function findAccounts($string){
            $arr = array();
            $arr = explode(",", $string);

            return $arr ;

        }



        /*
        *   Michael Lambertz.
        *    Commento : Funzione per il caricamento delle informazioni da file esterno
        *
        *
        *    Data : date()
        */


        function LoadData($file)
        {
            // Read file lines
            $lines = file($file);
            $data = array();
            foreach($lines as $line)
                $data[] = explode(';',trim($line));
            return $data;
        }

      // Colored table
      public  function FancyTable($header, $data, $pdf, $ori = 'p')
        {

            //$header = array('Country', 'Capital', 'Area (sq km)', 'Pop. (thousands)');
        // $data =
        // Colors, line width and bold font
            $pdf->SetFillColor(255,0,0);
            $pdf->SetTextColor(255);
            $pdf->SetDrawColor(128,0,0);
            $pdf->SetLineWidth(.3);
            $pdf->SetFont('','B');
        // Header

               $wd =   $pdf->GetPageWidth();
            if ( $ori == 'P'   ||  $ori == 'L'){
             //   $w = array(24, 24, 24, 24,24, 24, 24, 24);
                  $c = count($header);
                //  $wd = $pdf->GetPageWidth();
                  $wd = $wd - 10 ; // border
                $x = $wd / $c  ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            } elseif  ($ori == 'a'){
                $c = count($header);
                $x = 270 / $c  ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            }
            else {
                $w = array(423, 43, 43, 43,43, 43, 43, 43);
            }


            for($i=0;$i<count($header);$i++)
            $pdf->Cell($w[$i],7,$header[$i],1,0,'C',true);
            $pdf->Ln();
             // Color and font restoration
            $pdf->SetFillColor(224,235,255);
            $pdf->SetTextColor(0);
            $pdf->SetFont('Arial','',8);
            // data
            $fill = false;
            $i=0 ;



            foreach($data as $row)
            {

                $pdf->Cell($w[0],6,$row[0],'LR',0,'L',$fill);
                $pdf->Cell($w[1],6,$row[1],'LR',0,'L',$fill);
                $pdf->Cell($w[2],6,$row[2],'LR',0,'L',$fill);
                $pdf->Cell($w[3],6,$row[3],'LR',0,'L',$fill);
                $pdf->Cell($w[4],6,$row[4],'LR',0,'L',$fill);
                $pdf->Cell($w[5],6,$row[5],'LR',0,'L',$fill);
                $pdf->Cell($w[6],6,$row[6],'LR',0,'L',$fill);
                $pdf->Cell($w[7],6,$row[7],'LR',1,'',$fill);


                $fill = !$fill;
            }
        // Closing line
            $pdf->Ln();
     //     $pdf->Cell(array_sum($w),0,'','T');

                        $pdf->SetFont('Arial','',10);

        }






 // Colored table
      public  function FancyTable4($header, $data, $pdf, $ori = 'x')
        {

            //$header = array('Country', 'Capital', 'Area (sq km)', 'Pop. (thousands)');
        // $data =
        // Colors, line width and bold font
            $pdf->SetFillColor(255,0,0);
            $pdf->SetTextColor(255);
            $pdf->SetDrawColor(128,0,0);
            $pdf->SetLineWidth(.3);
            $pdf->SetFont('','B');
        // Header

               $wd =   $pdf->GetPageWidth();
            if ( $ori == 'P'   ||  $ori == 'L'){
             //   $w = array(48, 48, 48, 48);
                  $c = count($header);
                 $wd = $pdf->GetPageWidth();
                  $wd = $wd - 10 ; // border
                $x = $wd / $c   ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            } elseif  ($ori == 'a'){
                $c = count($header);
                $x = 270 / $c  ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            }
            else {
                $w = array(51, 51, 51 , 51 );
            }


            for($i=0;$i<count($header);$i++){
            $pdf->Cell($w[$i],7,$header[$i],1,0,'C',true);
            }
            $pdf->Ln();
             // Color and font restoration
            $pdf->SetFillColor(224,235,255);
            $pdf->SetTextColor(0);
            $pdf->SetFont('Arial','',8);
            // data
            $fill = false;
            $i=0 ;



            foreach($data as $row  => $value )
            {



                $pdf->Cell($w[0],6,$value[0],'LR',0,'L',$fill);
                $pdf->Cell($w[1],6,$value[1],'LR',0,'L',$fill);
                $pdf->Cell($w[2],6,$value[2],'LR',0,'L',$fill);
                $pdf->Cell($w[3],6,$value[3],'LR',0,'L',$fill);


                 $pdf->Ln();

                $fill = !$fill;
            }
        // Closing line

        $pdf->Cell(array_sum($w),0,'','T');

                        $pdf->SetFont('Arial','',10);

        }

        public  function FancyTable12($header, $data, $pdf, $ori = 'x')
        {

            //$header = array('Country', 'Capital', 'Area (sq km)', 'Pop. (thousands)');
        // $data =
        // Colors, line width and bold font
            $pdf->SetFillColor(255,0,0);
            $pdf->SetTextColor(255);
            $pdf->SetDrawColor(128,0,0);
            $pdf->SetLineWidth(.3);
            $pdf->SetFont('','B',6);
        // Header

               $wd =   $pdf->GetPageWidth();
            if ( $ori == 'P'   ||  $ori == 'L'){
             //   $w = array(48, 48, 48, 48);
                  $c = count($header);
                 $wd = $pdf->GetPageWidth();
                  $wd = $wd - 10 ; // border
                $x = $wd / $c   ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            } elseif  ($ori == 'a'){
                $c = count($header);
                $x = 270 / $c  ;
                for ($i=0; $i < $c ; $i++) {
                    $w[] = $x;
                }
            }
            else {
                $w = array(27, 25, 30, 35, 28, 20, 20, 20, 20, 20, 26, 20);
            }
            
            $nb=1;
            $h=7*$nb;

            for($i=0;$i<count($header);$i++){
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[$i],$h);
                $pdf->MultiCell($w[$i],7,$header[$i],1,'C',true);
                $pdf->SetXY($x+$w[$i],$y);
            }
            $pdf->Ln($h);
             // Color and font restoration
            $pdf->SetFillColor(224,235,255);
            $pdf->SetTextColor(0);
            $pdf->SetFont('Arial','',7);
            // data
            $fill = false;
            $i=0 ;

    

            foreach($data as $row  => $value )
            {
                
                $h=7;
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[0],$h);
                $pdf->MultiCell($w[0],$h,$value[0],'0','L',$fill);
                $pdf->SetXY($x+$w[0],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[1],$h);
                $pdf->MultiCell($w[1],$h,$value[1],'0','L',$fill);
                $pdf->SetXY($x+$w[1],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[2],$h);
                $pdf->MultiCell($w[2],$h,$value[2],'0','L',$fill);
                $pdf->SetXY($x+$w[2],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[3],$h);
                $pdf->MultiCell($w[3],$h,$value[3],'0','L',$fill);
                $pdf->SetXY($x+$w[3],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[4],$h);
                $pdf->MultiCell($w[4],$h,$value[4],'0','L',$fill);
                $pdf->SetXY($x+$w[4],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[5],$h);
                $pdf->MultiCell($w[5],$h,$value[5],'0','L',$fill);
                $pdf->SetXY($x+$w[5],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[6],$h);
                $pdf->MultiCell($w[6],$h,$value[6],'0','L',$fill);
                $pdf->SetXY($x+$w[6],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[7],$h);
                $pdf->MultiCell($w[7],$h,$value[7],'0','L',$fill);
                $pdf->SetXY($x+$w[7],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[8],$h);
                $pdf->MultiCell($w[8],$h,$value[8],'0','L',$fill);
                $pdf->SetXY($x+$w[8],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[9],$h);
                $pdf->MultiCell($w[9],$h,$value[9],'0','L',$fill);
                $pdf->SetXY($x+$w[9],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[10],$h);
                $pdf->MultiCell($w[10],$h,$value[10],'0','L',$fill);
                $pdf->SetXY($x+$w[10],$y);
                
                $x=$pdf->GetX();
                $y=$pdf->GetY();
                // $pdf->Rect($x,$y,$w[11],$h);
                $pdf->MultiCell($w[11],$h,$value[11],'0','L',$fill);
                $pdf->SetXY($x+$w[11],$y);
                
                $nb=2;
                $h=$h*$nb;                 
                
                $pdf->Ln($h);
          
                $fill = !$fill;
            }
        // Closing line
           
        $pdf->Cell(array_sum($w),0,'','T');

                        $pdf->SetFont('Arial','',10);

        }


    }

    ?>