<?php
/*******************************************************************************
* FPDF (Free PDF Document Generator) - Version simplifiée pour l'application   *
*******************************************************************************/

class FPDF {
    const VERSION = '1.86';
    protected $page;
    protected $n;
    protected $offsets;
    protected $buffer;
    protected $pages;
    protected $state;
    protected $compress;
    protected $k;
    protected $DefOrientation;
    protected $CurOrientation;
    protected $PageFormats;
    protected $dwPt;
    protected $dhPt;
    protected $wPt;
    protected $hPt;
    protected $w;
    protected $h;
    protected $lMargin;
    protected $tMargin;
    protected $rMargin;
    protected $bMargin;
    protected $cMargin;
    protected $x;
    protected $y;
    protected $lasth;
    protected $LineWidth;
    protected $fontpath;
    protected $CoreFonts;
    protected $fonts;
    protected $FontFiles;
    protected $diffs;
    protected $FontFamily;
    protected $FontStyle;
    protected $underline;
    protected $CurrentFont;
    protected $FontSizePt;
    protected $FontSize;
    protected $DrawColor;
    protected $FillColor;
    protected $TextColor;
    protected $ColorFlag;
    protected $ws;
    protected $images;
    protected $PageLinks;
    protected $links;
    protected $AutoPageBreak;
    protected $PageBreakTrigger;
    protected $InHeader;
    protected $InFooter;
    protected $AliasNbPages;
    protected $ZoomMode;
    protected $LayoutMode;
    protected $title;
    protected $subject;
    protected $author;
    protected $keywords;
    protected $creator;
    protected $PDFVersion;

    public function __construct($orientation='P', $unit='mm', $size='A4') {
        $this->page = 0;
        $this->n = 2;
        $this->buffer = '';
        $this->pages = [];
        $this->state = 0;
        $this->fonts = [];
        $this->FontFiles = [];
        $this->diffs = [];
        $this->images = [];
        $this->links = [];
        $this->PageLinks = [];
        $this->InHeader = false;
        $this->InFooter = false;
        $this->lasth = 0;
        $this->FontFamily = '';
        $this->FontStyle = '';
        $this->FontSizePt = 12;
        $this->underline = false;
        $this->DrawColor = '0 G';
        $this->FillColor = '0 g';
        $this->TextColor = '0 g';
        $this->ColorFlag = false;
        $this->ws = 0;
        $this->fontpath = dirname(__FILE__).'/font/';
        $this->CoreFonts = ['courier','helvetica','times','symbol','zapfdingbats'];
        $this->k = 1;
        if ($unit=='cm') $this->k = 28.346456692913;
        elseif ($unit=='mm') $this->k = 3.7795275590551;
        elseif ($unit=='in') $this->k = 72;
        elseif ($unit=='pt') $this->k = 1;
        
        $this->DefOrientation = strtoupper($orientation);
        $this->PageFormats = ['a3'=>[841.89,1190.55],'a4'=>[595.28,841.89],'a5'=>[420.94,595.28],'letter'=>[612,792],'legal'=>[612,1008]];
        $size = strtolower($size);
        if (!isset($this->PageFormats[$size])) $size = 'a4';
        $this->dwPt = $this->PageFormats[$size][0];
        $this->dhPt = $this->PageFormats[$size][1];
        
        if ($this->DefOrientation=='P') {
            $this->wPt = $this->dwPt;
            $this->hPt = $this->dhPt;
        } else {
            $this->wPt = $this->dhPt;
            $this->hPt = $this->dwPt;
        }
        
        $this->w = $this->wPt / $this->k;
        $this->h = $this->hPt / $this->k;
        $this->lMargin = 17/$this->k;
        $this->tMargin = 17/$this->k;
        $this->rMargin = 17/$this->k;
        $this->bMargin = 17/$this->k;
        $this->cMargin = 1;
        $this->LineWidth = 0.567/$this->k;
        $this->x = 0;
        $this->y = 0;
        $this->AutoPageBreak = true;
        $this->PageBreakTrigger = $this->h - $this->bMargin;
        $this->ZoomMode = 'fullpage';
        $this->LayoutMode = 'single';
        $this->title = '';
        $this->subject = '';
        $this->author = '';
        $this->keywords = '';
        $this->creator = '';
        $this->AliasNbPages = '{nb}';
        $this->PDFVersion = '1.3';
        $this->compress = true;
        $this->_begindoc();
    }

    protected function _begindoc() {
        $this->buffer .= "%PDF-{$this->PDFVersion}\n";
    }

    public function AddPage($orientation='', $size='', $rotation=0) {
        if ($this->page==0) {
            $this->AddFont('Arial','','arial.php');
            $this->AddFont('Arial','B','arialb.php');
            $this->AddFont('Arial','I','ariali.php');
            $this->SetFont('Arial','',11);
        }
        $this->page++;
        $this->pages[$this->page] = '';
        $this->PageLinks[$this->page] = [];
        $this->state = 2;
        $this->x = $this->lMargin;
        $this->y = $this->tMargin;
        $this->lasth = 0;
    }

    public function SetFont($family, $style='', $size=0) {
        $family = strtolower($family);
        if ($family=='') $family = $this->FontFamily;
        $style = strtoupper($style);
        if (strpos($style,'U')!==false) {
            $this->underline = true;
            $style = str_replace('U','',$style);
        } else $this->underline = false;
        if ($style=='IB') $style = 'BI';
        if ($size==0) $size = $this->FontSizePt;
        $this->FontSizePt = $size;
        $this->FontSize = $size/$this->k;
        $fontkey = $family.$style;
        if (!isset($this->fonts[$fontkey])) {
            if ($family=='arial') $family = 'helvetica';
            if (in_array($family,$this->CoreFonts)) {
                if ($family=='symbol' || $family=='zapfdingbats') $style = '';
                $fontkey = $family.$style;
                if (!isset($this->fonts[$fontkey]))
                    $this->AddFont($family,$style);
            }
        }
        $this->FontFamily = $family;
        $this->FontStyle = $style;
        $this->CurrentFont = &$this->fonts[$fontkey];
        $this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));
    }

    public function AddFont($family, $style='', $file='') {
        $family = strtolower($family);
        if ($file=='') $file = str_replace(' ','',$family).strtolower($style).'.php';
        $style = strtoupper($style);
        if ($style=='IB') $style = 'BI';
        $fontkey = $family.$style;
        if (isset($this->fonts[$fontkey])) return;
        include($this->fontpath.$file);
        if (!isset($name)) $name = 'Unknown';
        $i = count($this->fonts)+1;
        $this->fonts[$fontkey] = ['i'=>$i,'type'=>'core','name'=>$name,'up'=>-100,'ut'=>50,'cw'=>&$cw];
        $this->FontFiles[$fontkey]=['length1'=>0];
    }

    public function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='') {
        $s = '';
        if ($fill || $border==1) {
            if ($fill) $op = ($border==1) ? 'B' : 'f';
            else $op = 'S';
            $s = sprintf('%.2F %.2F %.2F %.2F re %s ',$this->x*$this->k,($this->h-$this->y)*$this->k,$w*$this->k,-$h*$this->k,$op);
        }
        if (is_string($border)) {
            $x = $this->x;
            $y = $this->y;
            if (strpos($border,'L')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$this->k,($this->h-$y)*$this->k,$x*$this->k,($this->h-($y+$h))*$this->k);
            if (strpos($border,'T')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$this->k,($this->h-$y)*$this->k,($x+$w)*$this->k,($this->h-$y)*$this->k);
            if (strpos($border,'R')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',($x+$w)*$this->k,($this->h-$y)*$this->k,($x+$w)*$this->k,($this->h-($y+$h))*$this->k);
            if (strpos($border,'B')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$this->k,($this->h-($y+$h))*$this->k,($x+$w)*$this->k,($this->h-($y+$h))*$this->k);
        }
        if ($txt!=='') {
            if (!isset($this->CurrentFont)) $this->SetFont('Arial');
            $s .= sprintf('BT 1 0 0 1 %.2F %.2F cm ',($this->x+.5)*$this->k,($this->h-($this->y+.5*$h-.3*$this->FontSize))*$this->k);
            if ($align=='R') $dx = $w-$this->cMargin-$this->GetStringWidth($txt);
            elseif ($align=='C') $dx = ($w-$this->GetStringWidth($txt))/2;
            else $dx = $this->cMargin;
            $s .= sprintf('/F%d %.2F Tf (%s) Tj ET',$this->CurrentFont['i'],$this->FontSizePt,$this->_escape($txt));
            if ($this->underline) $s .= sprintf(' %.2F %.2F %.2F %.2F re f ',$this->x*$this->k+$dx,($this->h-($this->y+.15*$this->FontSize))*$this->k,$this->GetStringWidth($txt)*$this->k,-$this->FontSize/20*$this->k);
        }
        if ($s) $this->_out($s);
        $this->lasth = $h;
        if ($ln>0) {
            $this->y += $h;
            if ($ln==1) $this->x = $this->lMargin;
        } else $this->x += $w;
    }

    public function MultiCell($w, $h, $txt, $border=0, $align='J', $fill=false) {
        $cw = &$this->CurrentFont['cw'];
        if ($w==0) $w = $this->w-$this->rMargin-$this->x;
        $wmax = ($w-2*$this->cMargin)*1000/$this->FontSize;
        $s = str_replace("\r",'',$txt);
        $nb = strlen($s);
        if ($nb>0 && $s[$nb-1]=="\n") $nb--;
        $b = 0;
        if ($border) {
            if ($border==1) { $border = 'LTRB'; $b = 'LRT'; $b2 = 'LR'; }
            else { $b2 = ''; if (strpos($border,'L')!==false) $b2 .= 'L'; if (strpos($border,'R')!==false) $b2 .= 'R'; $b = (strpos($border,'T')!==false) ? $b2.'T' : $b2; }
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $ns = 0;
        $nl = 1;
        while ($i<$nb) {
            $c = $s[$i];
            if ($c=="\n") {
                if ($this->ws>0) { $this->ws = 0; $this->_out('0 Tw'); }
                $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $ns = 0;
                $nl++;
                if ($border && $nl==2) $b = $b2;
                continue;
            }
            if ($c==' ') { $sep = $i; $ls = $l; $ns++; }
            $l += $cw[$c];
            if ($l>$wmax) {
                if ($sep==-1) {
                    if ($i==$j) $i++;
                    if ($this->ws>0) { $this->ws = 0; $this->_out('0 Tw'); }
                    $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
                } else {
                    if ($align=='J') { $this->ws = ($ns>1) ? ($wmax-$ls)/1000*$this->FontSize/($ns-1) : 0; $this->_out(sprintf('%.3F Tw',$this->ws*$this->k)); }
                    $this->Cell($w,$h,substr($s,$j,$sep-$j),$b,2,$align,$fill);
                    $i = $sep+1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $ns = 0;
                $nl++;
                if ($border && $nl==2) $b = $b2;
            } else $i++;
        }
        if ($this->ws>0) { $this->ws = 0; $this->_out('0 Tw'); }
        if ($border && strpos($border,'B')!==false) $b .= 'B';
        $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
        $this->x = $this->lMargin;
    }

    public function Text($x, $y, $txt) {
        $s = sprintf('BT %.2F %.2F Td (%s) Tj ET',$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        $this->_out($s);
    }

    public function Line($x1, $y1, $x2, $y2) {
        $this->_out(sprintf('%.2F %.2F m %.2F %.2F l S',$x1*$this->k,($this->h-$y1)*$this->k,$x2*$this->k,($this->h-$y2)*$this->k));
    }

    public function Rect($x, $y, $w, $h, $style='') {
        if ($style=='F') $op = 'f';
        elseif ($style=='FD' || $style=='DF') $op = 'B';
        else $op = 'S';
        $this->_out(sprintf('%.2F %.2F %.2F %.2F re %s',$x*$this->k,($this->h-$y)*$this->k,$w*$this->k,-$h*$this->k,$op));
    }

    public function Ln($h=null) {
        $this->x = $this->lMargin;
        if (is_null($h)) $this->y += $this->lasth;
        else $this->y += $h;
    }

    public function GetX() { return $this->x; }
    public function SetX($x) { $this->x = (($x>=0) ? $x : $this->w+$x); }
    public function GetY() { return $this->y; }
    public function SetY($y) { $this->y = (($y>=0) ? $y : $this->h+$y); }
    public function SetXY($x, $y) { $this->SetX($x); $this->SetY($y); }

    protected function GetStringWidth($s) {
        $cw = &$this->CurrentFont['cw'];
        $w = 0;
        $l = strlen($s);
        for ($i=0;$i<$l;$i++) $w += $cw[$s[$i]];
        return $w*$this->FontSize/1000;
    }

    protected function _escape($s) {
        $s = str_replace('\\','\\\\',$s);
        $s = str_replace('(','\\(',$s);
        $s = str_replace(')','\\)',$s);
        $s = str_replace("\r",'\\r',$s);
        return $s;
    }

    protected function _out($s) {
        if ($this->state==2) $this->pages[$this->page] .= $s."\n";
        elseif ($this->state==1) $this->_put($s);
        elseif ($this->state==0) $this->Error('No page has been added yet. Use AddPage().');
        elseif ($this->state==3) $this->Error('The document is closed.');
    }

    protected function _put($s) {
        $this->buffer .= $s."\n";
    }

    protected function _getoffset() { return strlen($this->buffer); }

    public function Close() {
        if ($this->state==3) return;
        if ($this->page==0) $this->AddPage();
        if ($this->InFooter) $this->Footer();
        if ($this->InHeader) $this->Header();
        $this->_enddoc();
        $this->state = 3;
    }

    protected function _enddoc() {
        $this->_put('%EOF');
    }

    public function Output($dest='', $name='', $isUTF8=false) {
        $this->Close();
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="'.$name.'"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $this->buffer;
    }

    public function Error($msg) { die('<b>FPDF error:</b> '.$msg); }
    
    public function SetMargins($left, $top, $right=null) {
        $this->lMargin = $left;
        $this->tMargin = $top;
        if ($right===null) $right = $left;
        $this->rMargin = $right;
    }
    
    public function SetAutoPageBreak($auto, $margin=0) {
        $this->AutoPageBreak = $auto;
        $this->bMargin = $margin;
        $this->PageBreakTrigger = $this->h - $margin;
    }
}
?>
