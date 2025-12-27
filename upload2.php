<?php
$files = glob('./uploads/'); // get all file names
foreach($files as $file){ // iterate files
  if(is_file($file)) {
    unlink(realpath($file)); // delete file
  }
}
$files = glob('./PDF/'); // get all file names
foreach($files as $file){ // iterate files
  if(is_file($file)) {
    unlink(realpath($file)); // delete file
  }
}

?>
<?php

header('Content-Type: application/json');
require('./fpdf185/fpdf.php');
// define('FPDF_FONTPATH', './fpdf185/font/');

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('./images/logo.jpg',2.4,-0.15,3.5);
    // Arial bold 15
    $this->SetFont('Times','B',13);
    $this->SetXY(-2.5, .25);
    $this->Cell(1,.393701,"Sl. no.: ",0,0,'R');
    $this->SetFont('Times','I',13);
    $this->Cell(1,.393701,$_POST['serial'],0,1,'L');
}

// Page footer
function Footer()
{
}
}

class PDF_TextBox extends PDF
{

function drawTextBox($strText, $w, $h, $align='L', $valign='T', $border=true)
{
    $xi=$this->GetX();
    $yi=$this->GetY();
    
    $hrow=$this->FontSize;
    $textrows=$this->drawRows($w,$hrow,$strText,0,$align,0,0,0);
    $maxrows=floor($h/$this->FontSize);
    $rows=min($textrows,$maxrows);

    $dy=0;
    if (strtoupper($valign)=='M')
        $dy=($h-$rows*$this->FontSize)/2;
    if (strtoupper($valign)=='B')
        $dy=$h-$rows*$this->FontSize;

    $this->SetY($yi+$dy);
    $this->SetX($xi);

    $this->drawRows($w,$hrow,$strText,0,$align,false,$rows,1);

    if ($border)
        $this->Rect($xi,$yi,$w,$h);
}

function drawRows($w, $h, $txt, $border=0, $align='J', $fill=false, $maxline=0, $prn=0)
{
    if(!isset($this->CurrentFont))
        $this->Error('No font has been set');
    $cw=$this->CurrentFont['cw'];
    if($w==0)
        $w=$this->w-$this->rMargin-$this->x;
    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
    $s=str_replace("\r",'',(string)$txt);
    $nb=strlen($s);
    if($nb>0 && $s[$nb-1]=="\n")
        $nb--;
    $b=0;
    if($border)
    {
        if($border==1)
        {
            $border='LTRB';
            $b='LRT';
            $b2='LR';
        }
        else
        {
            $b2='';
            if(is_int(strpos($border,'L')))
                $b2.='L';
            if(is_int(strpos($border,'R')))
                $b2.='R';
            $b=is_int(strpos($border,'T')) ? $b2.'T' : $b2;
        }
    }
    $sep=-1;
    $i=0;
    $j=0;
    $l=0;
    $ns=0;
    $nl=1;
    while($i<$nb)
    {
        //Get next character
        $c=$s[$i];
        if($c=="\n")
        {
            //Explicit line break
            if($this->ws>0)
            {
                $this->ws=0;
                if ($prn==1) $this->_out('0 Tw');
            }
            if ($prn==1) {
                $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
            }
            $i++;
            $sep=-1;
            $j=$i;
            $l=0;
            $ns=0;
            $nl++;
            if($border && $nl==2)
                $b=$b2;
            if ( $maxline && $nl > $maxline )
                return substr($s,$i);
            continue;
        }
        if($c==' ')
        {
            $sep=$i;
            $ls=$l;
            $ns++;
        }
        $l+=$cw[$c];
        if($l>$wmax)
        {
            //Automatic line break
            if($sep==-1)
            {
                if($i==$j)
                    $i++;
                if($this->ws>0)
                {
                    $this->ws=0;
                    if ($prn==1) $this->_out('0 Tw');
                }
                if ($prn==1) {
                    $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
                }
            }
            else
            {
                if($align=='J')
                {
                    $this->ws=($ns>1) ? ($wmax-$ls)/1000*$this->FontSize/($ns-1) : 0;
                    if ($prn==1) $this->_out(sprintf('%.3F Tw',$this->ws*$this->k));
                }
                if ($prn==1){
                    $this->Cell($w,$h,substr($s,$j,$sep-$j),$b,2,$align,$fill);
                }
                $i=$sep+1;
            }
            $sep=-1;
            $j=$i;
            $l=0;
            $ns=0;
            $nl++;
            if($border && $nl==2)
                $b=$b2;
            if ( $maxline && $nl > $maxline )
                return substr($s,$i);
        }
        else
            $i++;
    }
    //Last chunk
    if($this->ws>0)
    {
        $this->ws=0;
        if ($prn==1) $this->_out('0 Tw');
    }
    if($border && is_int(strpos($border,'B')))
        $b.='B';
    if ($prn==1) {
        $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
    }
    $this->x=$this->lMargin;
    return $nl;
}
}

$uploaded = [];
$allowed = ['png', 'jpg','JPG','PNG','jpeg','JPEG','tiff','TIFF','BMP','bmp','GIF','gif','SVG','svg'];

$succeeded = [];
$failed = [];

if(!empty($_FILES['file'])){
    
    $pdf=new PDF_TextBox('P','in','A4');
    $pdf->AddFont('Times', '', 'times.php');
  	$pdf->SetFont('Times', '', 13);
    $pdf->AliasNbPages();
    $pdf->AddPage();
    
    $count = 0;
    $counter = 0;
	foreach($_FILES['file']['name'] as $key => $name){        
		if($_FILES['file']['error'][$key] === 0){
			$temp = $_FILES['file']['tmp_name'][$key];

			$ext = explode('.', $name);
			$ext = strtolower(end($ext));
			
			$file = md5_file($temp) . time() . '.' . $ext;

			if(in_array($ext, $allowed) === true && move_uploaded_file($temp, "uploads/{$file}") === true){
                $im = new \Imagick("uploads/{$file}");
                $imageprops = $im->getImageGeometry();
                $width = $imageprops['width'];
                $height = $imageprops['height'];
                $newHeight = 120;
                $newWidth = 324;
                $im->resizeImage($newWidth,$newHeight, \Imagick::FILTER_LANCZOS, 0.9, true);
                if($count>5){
                    $pdf->AddPage();
                    $count=0;
                }
                $pdf->Rect(0.75+($count%2==1?3.40+0.1:0),0.75+($count>3?6.46:($count>1?3.23:0)),3.40,2.70+($count>1?0.01:0));
                $pdf->Image("./uploads/{$file}",0.76 +($count%2==1?3.40+.1:0),0.76+($count>3?6.46:($count>1?3.23:0)),$newWidth/96,2.69,$ext);
                $pdf->SetFont('Times');
                $pdf->SetXY(0.75+($count%2==1?3.40:0), 0.75+($count<=1?2.70:3.00*($count>3?3.05:($count>1?1.97:1))));
                
                if(!empty($_POST['desc'])){ 
                    $pdf->drawTextBox($_POST['desc'][$counter], 3.4, 0.5, 'C', 'M', false);           
                }
                if($im->writeImage("uploads/{$file}") === true){
                    $succeeded[] = array(
                        'name' => $name,
                        'file' => $file
                    );
                }
				
			}else{
				$failed[] = array(
					'name' => $name
				);
			}
		}
        $count++;
        $counter++;
	}
    
    $filename='PDF/'.$_POST['serial'].'_'.time().'.pdf';
    $pdf->Output($filename,'F');
	if(!empty($_POST['ajax'])){
        $pdffile[] = array(
            'name' => $filename,
            'file' => 'image_resize/'.$filename
        ); 
		echo json_encode(array(
			'succeeded' => $pdffile,
			'failed' => $failed
		));

    }
    
}

?>