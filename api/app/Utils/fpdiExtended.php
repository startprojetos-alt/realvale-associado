<?php
namespace App\Utils;

define('FPDF_FONTPATH',public_path("fonts"));

use Fpdf\Fpdf;
use setasign\Fpdi\Fpdi;
use App\Anexo;

//function hex2dec
//returns an associative array (keys: R,G,B) from a hex html code (e.g. #3FE5AA)
function hex2dec($couleur = "#000000"){
    $R = substr($couleur, 1, 2);
    $rouge = hexdec($R);
    $V = substr($couleur, 3, 2);
    $vert = hexdec($V);-
    $B = substr($couleur, 5, 2);
    $bleu = hexdec($B);
    $tbl_couleur = array();
    $tbl_couleur['R']=$rouge;
    $tbl_couleur['G']=$vert;
    $tbl_couleur['B']=$bleu;
    return $tbl_couleur;
}

//conversion pixel -> millimeter in 72 dpi
function px2mm($px){
    return $px*25.4/72;
}

function txtentities($html){
    $trans = get_html_translation_table(HTML_ENTITIES);
    $trans = array_flip($trans);
    return strtr($html, $trans);
}

class fpdiExtended extends Fpdi {

    protected $B;
    protected $I;
    protected $U;
    protected $HREF;
    protected $fontList;
    protected $issetfont;
    protected $issetcolor;
    var $widths;
    var $aligns;
    var $col = 0;

    protected $T128;
    protected $ABCset = "";
    protected $Aset = "";
    protected $Bset = "";
    protected $Cset = "";
    protected $SetFrom;
    protected $SetTo;
    protected $JStart = array("A"=>103, "B"=>104, "C"=>105);
    protected $JSwap = array("A"=>101, "B"=>100, "C"=>99);

    function __construct($orientation='P', $unit='mm', $format='A4')
    {
        //Call parent constructor
        parent::__construct($orientation,$unit,$format);

        //Initialization
        $this->B=0;
        $this->I=0;
        $this->U=0;
        $this->HREF='';

        $this->tableborder=1;
        $this->tdbegin=false;
        $this->tdwidth=0;
        $this->tdheight=0;
        $this->tdalign="L";
        $this->tdbgcolor=false;

        $this->oldx=0;
        $this->oldy=0;

        $this->listbegin=false;

        $this->fontList=array("arial","times","courier","helvetica","symbol","georgia","impact","tahoma","verdana");
        $this->fontalign="L";
        $this->fonttype="";
        $this->issetalign=false;
        $this->issetfont=false;
        $this->issetcolor=false;

        $this->max_width=0;
        $this->max_height=0;
        $this->margin_left=0;
        $this->margin_right=0;
        $this->initial_x=8;
        $this->initial_y=10;

        $this->T128[] = array(2, 1, 2, 2, 2, 2);           //0 : [ ]               // composition des caractères
        $this->T128[] = array(2, 2, 2, 1, 2, 2);           //1 : [!]
        $this->T128[] = array(2, 2, 2, 2, 2, 1);           //2 : ["]
        $this->T128[] = array(1, 2, 1, 2, 2, 3);           //3 : [#]
        $this->T128[] = array(1, 2, 1, 3, 2, 2);           //4 : [$]
        $this->T128[] = array(1, 3, 1, 2, 2, 2);           //5 : [%]
        $this->T128[] = array(1, 2, 2, 2, 1, 3);           //6 : [&]
        $this->T128[] = array(1, 2, 2, 3, 1, 2);           //7 : [']
        $this->T128[] = array(1, 3, 2, 2, 1, 2);           //8 : [(]
        $this->T128[] = array(2, 2, 1, 2, 1, 3);           //9 : [)]
        $this->T128[] = array(2, 2, 1, 3, 1, 2);           //10 : [*]
        $this->T128[] = array(2, 3, 1, 2, 1, 2);           //11 : [+]
        $this->T128[] = array(1, 1, 2, 2, 3, 2);           //12 : [,]
        $this->T128[] = array(1, 2, 2, 1, 3, 2);           //13 : [-]
        $this->T128[] = array(1, 2, 2, 2, 3, 1);           //14 : [.]
        $this->T128[] = array(1, 1, 3, 2, 2, 2);           //15 : [/]
        $this->T128[] = array(1, 2, 3, 1, 2, 2);           //16 : [0]
        $this->T128[] = array(1, 2, 3, 2, 2, 1);           //17 : [1]
        $this->T128[] = array(2, 2, 3, 2, 1, 1);           //18 : [2]
        $this->T128[] = array(2, 2, 1, 1, 3, 2);           //19 : [3]
        $this->T128[] = array(2, 2, 1, 2, 3, 1);           //20 : [4]
        $this->T128[] = array(2, 1, 3, 2, 1, 2);           //21 : [5]
        $this->T128[] = array(2, 2, 3, 1, 1, 2);           //22 : [6]
        $this->T128[] = array(3, 1, 2, 1, 3, 1);           //23 : [7]
        $this->T128[] = array(3, 1, 1, 2, 2, 2);           //24 : [8]
        $this->T128[] = array(3, 2, 1, 1, 2, 2);           //25 : [9]
        $this->T128[] = array(3, 2, 1, 2, 2, 1);           //26 : [:]
        $this->T128[] = array(3, 1, 2, 2, 1, 2);           //27 : [;]
        $this->T128[] = array(3, 2, 2, 1, 1, 2);           //28 : [<]
        $this->T128[] = array(3, 2, 2, 2, 1, 1);           //29 : [=]
        $this->T128[] = array(2, 1, 2, 1, 2, 3);           //30 : [>]
        $this->T128[] = array(2, 1, 2, 3, 2, 1);           //31 : [?]
        $this->T128[] = array(2, 3, 2, 1, 2, 1);           //32 : [@]
        $this->T128[] = array(1, 1, 1, 3, 2, 3);           //33 : [A]
        $this->T128[] = array(1, 3, 1, 1, 2, 3);           //34 : [B]
        $this->T128[] = array(1, 3, 1, 3, 2, 1);           //35 : [C]
        $this->T128[] = array(1, 1, 2, 3, 1, 3);           //36 : [D]
        $this->T128[] = array(1, 3, 2, 1, 1, 3);           //37 : [E]
        $this->T128[] = array(1, 3, 2, 3, 1, 1);           //38 : [F]
        $this->T128[] = array(2, 1, 1, 3, 1, 3);           //39 : [G]
        $this->T128[] = array(2, 3, 1, 1, 1, 3);           //40 : [H]
        $this->T128[] = array(2, 3, 1, 3, 1, 1);           //41 : [I]
        $this->T128[] = array(1, 1, 2, 1, 3, 3);           //42 : [J]
        $this->T128[] = array(1, 1, 2, 3, 3, 1);           //43 : [K]
        $this->T128[] = array(1, 3, 2, 1, 3, 1);           //44 : [L]
        $this->T128[] = array(1, 1, 3, 1, 2, 3);           //45 : [M]
        $this->T128[] = array(1, 1, 3, 3, 2, 1);           //46 : [N]
        $this->T128[] = array(1, 3, 3, 1, 2, 1);           //47 : [O]
        $this->T128[] = array(3, 1, 3, 1, 2, 1);           //48 : [P]
        $this->T128[] = array(2, 1, 1, 3, 3, 1);           //49 : [Q]
        $this->T128[] = array(2, 3, 1, 1, 3, 1);           //50 : [R]
        $this->T128[] = array(2, 1, 3, 1, 1, 3);           //51 : [S]
        $this->T128[] = array(2, 1, 3, 3, 1, 1);           //52 : [T]
        $this->T128[] = array(2, 1, 3, 1, 3, 1);           //53 : [U]
        $this->T128[] = array(3, 1, 1, 1, 2, 3);           //54 : [V]
        $this->T128[] = array(3, 1, 1, 3, 2, 1);           //55 : [W]
        $this->T128[] = array(3, 3, 1, 1, 2, 1);           //56 : [X]
        $this->T128[] = array(3, 1, 2, 1, 1, 3);           //57 : [Y]
        $this->T128[] = array(3, 1, 2, 3, 1, 1);           //58 : [Z]
        $this->T128[] = array(3, 3, 2, 1, 1, 1);           //59 : [[]
        $this->T128[] = array(3, 1, 4, 1, 1, 1);           //60 : [\]
        $this->T128[] = array(2, 2, 1, 4, 1, 1);           //61 : []]
        $this->T128[] = array(4, 3, 1, 1, 1, 1);           //62 : [^]
        $this->T128[] = array(1, 1, 1, 2, 2, 4);           //63 : [_]
        $this->T128[] = array(1, 1, 1, 4, 2, 2);           //64 : [`]
        $this->T128[] = array(1, 2, 1, 1, 2, 4);           //65 : [a]
        $this->T128[] = array(1, 2, 1, 4, 2, 1);           //66 : [b]
        $this->T128[] = array(1, 4, 1, 1, 2, 2);           //67 : [c]
        $this->T128[] = array(1, 4, 1, 2, 2, 1);           //68 : [d]
        $this->T128[] = array(1, 1, 2, 2, 1, 4);           //69 : [e]
        $this->T128[] = array(1, 1, 2, 4, 1, 2);           //70 : [f]
        $this->T128[] = array(1, 2, 2, 1, 1, 4);           //71 : [g]
        $this->T128[] = array(1, 2, 2, 4, 1, 1);           //72 : [h]
        $this->T128[] = array(1, 4, 2, 1, 1, 2);           //73 : [i]
        $this->T128[] = array(1, 4, 2, 2, 1, 1);           //74 : [j]
        $this->T128[] = array(2, 4, 1, 2, 1, 1);           //75 : [k]
        $this->T128[] = array(2, 2, 1, 1, 1, 4);           //76 : [l]
        $this->T128[] = array(4, 1, 3, 1, 1, 1);           //77 : [m]
        $this->T128[] = array(2, 4, 1, 1, 1, 2);           //78 : [n]
        $this->T128[] = array(1, 3, 4, 1, 1, 1);           //79 : [o]
        $this->T128[] = array(1, 1, 1, 2, 4, 2);           //80 : [p]
        $this->T128[] = array(1, 2, 1, 1, 4, 2);           //81 : [q]
        $this->T128[] = array(1, 2, 1, 2, 4, 1);           //82 : [r]
        $this->T128[] = array(1, 1, 4, 2, 1, 2);           //83 : [s]
        $this->T128[] = array(1, 2, 4, 1, 1, 2);           //84 : [t]
        $this->T128[] = array(1, 2, 4, 2, 1, 1);           //85 : [u]
        $this->T128[] = array(4, 1, 1, 2, 1, 2);           //86 : [v]
        $this->T128[] = array(4, 2, 1, 1, 1, 2);           //87 : [w]
        $this->T128[] = array(4, 2, 1, 2, 1, 1);           //88 : [x]
        $this->T128[] = array(2, 1, 2, 1, 4, 1);           //89 : [y]
        $this->T128[] = array(2, 1, 4, 1, 2, 1);           //90 : [z]
        $this->T128[] = array(4, 1, 2, 1, 2, 1);           //91 : [{]
        $this->T128[] = array(1, 1, 1, 1, 4, 3);           //92 : [|]
        $this->T128[] = array(1, 1, 1, 3, 4, 1);           //93 : [}]
        $this->T128[] = array(1, 3, 1, 1, 4, 1);           //94 : [~]
        $this->T128[] = array(1, 1, 4, 1, 1, 3);           //95 : [DEL]
        $this->T128[] = array(1, 1, 4, 3, 1, 1);           //96 : [FNC3]
        $this->T128[] = array(4, 1, 1, 1, 1, 3);           //97 : [FNC2]
        $this->T128[] = array(4, 1, 1, 3, 1, 1);           //98 : [SHIFT]
        $this->T128[] = array(1, 1, 3, 1, 4, 1);           //99 : [Cswap]
        $this->T128[] = array(1, 1, 4, 1, 3, 1);           //100 : [Bswap]
        $this->T128[] = array(3, 1, 1, 1, 4, 1);           //101 : [Aswap]
        $this->T128[] = array(4, 1, 1, 1, 3, 1);           //102 : [FNC1]
        $this->T128[] = array(2, 1, 1, 4, 1, 2);           //103 : [Astart]
        $this->T128[] = array(2, 1, 1, 2, 1, 4);           //104 : [Bstart]
        $this->T128[] = array(2, 1, 1, 2, 3, 2);           //105 : [Cstart]
        $this->T128[] = array(2, 3, 3, 1, 1, 1);           //106 : [STOP]
        $this->T128[] = array(2, 1);                       //107 : [END BAR]

        for ($i = 32; $i <= 95; $i++) {                                            // jeux de caractères
            $this->ABCset .= chr($i);
        }
        $this->Aset = $this->ABCset;
        $this->Bset = $this->ABCset;

        for ($i = 0; $i <= 31; $i++) {
            $this->ABCset .= chr($i);
            $this->Aset .= chr($i);
        }
        for ($i = 96; $i <= 127; $i++) {
            $this->ABCset .= chr($i);
            $this->Bset .= chr($i);
        }
        for ($i = 200; $i <= 210; $i++) {                                           // controle 128
            $this->ABCset .= chr($i);
            $this->Aset .= chr($i);
            $this->Bset .= chr($i);
        }
        $this->Cset="0123456789".chr(206);

        for ($i=0; $i<96; $i++) {                                                   // convertisseurs des jeux A & B
            @$this->SetFrom["A"] .= chr($i);
            @$this->SetFrom["B"] .= chr($i + 32);
            @$this->SetTo["A"] .= chr(($i < 32) ? $i+64 : $i-32);
            @$this->SetTo["B"] .= chr($i);
        }
        for ($i=96; $i<107; $i++) {                                                 // contrôle des jeux A & B
            @$this->SetFrom["A"] .= chr($i + 104);
            @$this->SetFrom["B"] .= chr($i + 104);
            @$this->SetTo["A"] .= chr($i);
            @$this->SetTo["B"] .= chr($i);
        }

    }

    function SetWidths($w)
    {
        $this->widths=$w;
    }

    function SetAligns($a)
    {
        //Set the array of column alignments
        $this->aligns=$a;
    }

    function Row($data,$tag)
    {
        //Calculate the height of the row
        $columns = array();
        $bigger_height = 0;

        for($key=0;$key<count($data);$key++) {
            if (isset($data[$key])) {
                $value = $data[$key];
                if ($key == 0) {
                    $height=0;
                }

                if (isset($data[$key]->tdwidth) && $data[$key]->tdwidth) {
                    $width = ($this->max_width / 100) * $data[$key]->tdwidth;
                } else {
                    $width = $this->max_width / count($data);
                }

                $height;
                $nb=0;

                if (isset($value)) {
                    $nb=max($nb,$this->NbLines($width,$value->e));
                }

                if ($nb > 1) {
                    $height=($this->FontSize * 1.25)*$nb;
                } else {
                    $height=($this->FontSize * 1.5)*$nb;
                }

                if ($height > $bigger_height) {
                    $bigger_height = $height;
                }

                if (isset($value)) {
                    $this->CheckPageBreak($height);
                    $align=isset($value->tdalign) ? $value->tdalign : 'L';

                    if (strlen($value->e) != 0) {
                        $result = (object) [
                            'width' => $width,
                            'height' => $height,
                            'align' => $align,
                            'text' => $value->e,
                            'nb' => $nb,
                        ];

                        array_push($columns, $result);
                    }

                }
            }
        }

        if (isset($columns)) {
            for($i=0;$i<count($columns);$i++) {
                $width = $columns[$i]->width;

                $w = $width;
                $h = $columns[$i]->height;
                $nb = $columns[$i]->nb;
                $a = $columns[$i]->align;
                $e = $columns[$i]->text;
                $x = $this->GetX();
                $y = $this->GetY();

                if ($bigger_height > $h) {
                    $h = $bigger_height;
                }

                if ($tag == "TH") {
                    $this->SetFont($this->fontList[0],'B',8);
                } else {
                    // $this->SetFont($this->fontList[0],'B',8);
                }

                if ($this->col == 0) {
                    if ($i == 0) {
                        $this->SetX($this->initial_x);
                        $this->Rect($x,$y,$w,$h,"");
                        $this->MultiCell($w,$h / $nb,$e,0,$a,0);
                        $this->SetXY($x + $w,$y);
                    } else {
                        $this->Rect($x,$y,$w,$h,"");
                        $this->MultiCell($w,$h / $nb,$e,0,$a,0);
                        $this->SetXY($x + $w,$y);
                    }
                } elseif ($this->col == 1) {
                    if ($i == 0) {
                        $x = $this->initial_x;
                        $this->SetX($x);
                        $this->Rect($x,$y,$w,$h,"");
                        $this->MultiCell($w,$h / $nb,$e,0,$a,0);
                        $this->SetXY($this->initial_x + $w,$y);
                    } else {
                        $x = $this->GetX();
                        $this->Rect($x,$y,$w,$h,"");
                        $this->MultiCell($w,$h / $nb,$e,0,$a,0);
                        $this->SetXY($x + $w,$y);
                    }
                }

                if ($i == count($columns) - 1) {
                    $this->SetXY($this->initial_x, $y + $h);
                }
            }
        }
    }

    function CheckPageBreak($h)
    {
        //If the height h would cause an overflow, add a new page immediately
        if($this->GetY()+$h>$this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w,$txt)
    {
        //Computes the number of lines a MultiCell of width w will take
        $cw=&$this->CurrentFont['cw'];
        if($w==0)
            $w=$this->w-$this->rMargin-$this->x;
        $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
        $s=str_replace("\r",'',$txt);
        $nb=strlen($s);
        if($nb>0 and $s[$nb-1]=="\n")
            $nb--;
        $sep=-1;
        $i=0;
        $j=0;
        $l=0;
        $nl=1;
        while($i<$nb)
        {
            $c=$s[$i];
            if($c=="\n")
            {
                $i++;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep=$i;
            $l+=$cw[$c];
            if($l>$wmax)
            {
                if($sep==-1)
                {
                    if($i==$j)
                        $i++;
                }
                else
                    $i=$sep+1;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }

    //////////////////////////////////////
    //html parser

    function WriteHTML($htmls,$max_width,$max_height,$initial_x,$initial_y)
    {
        if (is_array($htmls)) {

            foreach ($htmls as &$html) {
                $html=str_replace("<br></td>","\n</td>",$html); //replace carriage returns with spaces
                $html = preg_replace('/(<br>)/',"\n", $html);
                preg_match_all('/<td style="width: (.*?);">/', $html, $tds_widths);
                preg_match_all("/<th>(.*?)<\/th>/", $html, $ths_widths);
                preg_match_all("/<td>(.*?)<\/td>/", $html, $tds_content);

                if (isset($tds_widths[1]) && isset($ths_widths[1])) {
                    foreach ($ths_widths[0] as $key => $value) {
                        if ($value) {
                            $th_replaced = preg_replace("/<th>{0}/", '<th style="width: '.$tds_widths[1][$key].'"', $value);
                            $html = str_replace($value,$th_replaced,$html,$count);
                        }
                    }
                }
            }
            $html = $htmls[0]."{nova coluna}".$htmls[1];
        } else {
            $html=$htmls;
            $html=str_replace("<br></td>","\n</td>",$html); //replace carriage returns with spaces
            $html = preg_replace('/(<br>)/',"\n", $html);
            preg_match_all('/<td style="width: (.*?);">/', $html, $tds_widths);
            preg_match_all("/<th>(.*?)<\/th>/", $html, $ths_widths);
            preg_match_all("/<td>(.*?)<\/td>/", $html, $tds_content);

            if (isset($tds_widths[1]) && isset($ths_widths[1])) {
                foreach ($ths_widths[0] as $key => $value) {
                    if ($value) {

                        $th_replaced = preg_replace("/<th>{0}/", '<th style="width: '.$tds_widths[1][$key].'"', $value);
                        $html = str_replace($value,$th_replaced,$html,$count);
                    }
                }
            }
        }

        $this->SetXY($initial_x,$initial_y);
        $this->SetLeftMargin($initial_x);

        $this->initial_x = $initial_x;
        $this->initial_y = $initial_y;
        $this->max_width = $max_width;
        $this->max_height = $max_height;

        $html=strip_tags($html,"<b><u><i><a><img><p><span><br><strong><em><font><blockquote><hr><td><th><tr><table><sup><ul><ol><li>"); //remove all unsupported tags
        $a=preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE); //explode the string
        $columns = array();

        foreach($a as $i=>$e)
        {
            if($i%2==0)
            {
                //Text
                if ($this->GetY() >= $this->max_height || $e == "{nova coluna}") {
                    $this->SetXY($max_width + $initial_x,12);
                    $this->initial_x = $max_width + $initial_x;
                    $this->AcceptPageBreak(12);

                    // var_dump($this->max_height);

                    if ($this->max_width >= 191.75) {
                        return;
                    }else{
                        continue;
                    }

                }
                // if ($e == "{nova coluna}") {
                //     $this->SetXY($max_width + $initial_x,12);
                //     $this->initial_x = $max_width + $initial_x;
                //     $this->AcceptPageBreak(12);
                //     continue;
                // }
                if($this->HREF) {
                    $this->PutLink($this->HREF,$e);
                } elseif($this->tdbegin) {

                    if(trim($e)!='' && $e!="&nbsp;") {
                        $e = html_entity_decode($e,ENT_QUOTES,"UTF-8");
                        // $e = format_to_pdf($e);
                    }

                    $obj = (object) [
                        'tdwidth' => $this->tdwidth,
                        'tdheight' => $this->tdheight,
                        'e' => $e,
                        'tableborder' => $this->tableborder,
                        'tdalign' => $this->tdalign,
                        'tdbgcolor' => $this->tdbgcolor,
                    ];

                    array_push($columns, $obj);
                } elseif ($this->listbegin) {
                    if ($e != "") {
                        $bullet;
                        $test1 = array();
                        if ($this->listtype == "ul") {
                            $bullet = chr(149);
                        } else {
                            $this->listnumber = $this->listnumber + 1;
                            $bullet = $this->listnumber . ".";
                        }

                        $this->SetFont($this->fontList[0],'',8);

                        $e = html_entity_decode($e);
                        $e = format_to_pdf( stripslashes(txtentities($e)));

                        $list['bullet'] = $bullet;
                        $list['margin'] = ' ';
                        $list['indent'] = 0;
                        $list['spacer'] = 0;
                        $list['text'] = array();
                        $list['text'][0] = $e;

                        $w = $this->GetStringWidth($e);
                        $h = $this->FontSize;
                        $x = $this->GetX();
                        $y = $this->GetY();

                        if ($x + $w >= ($this->max_width + $this->initial_x)) {
                            $this->SetXY($this->initial_x, $y + $h);
                        }

                        $this->MultiCellBltArray($this->max_width,$h,$list);
                    }
                } else {
                    $e = html_entity_decode($e);
                    $e = format_to_pdf( stripslashes(txtentities($e)));
                    $x = $this->GetX();
                    $w = $this->max_width;
                    $h = $this->FontSize * 1.25;
                    $y = $this->GetY();
                    $nb=0;

                    if ($w) {
                        if ($w > $this->max_width) {
                            $w = $this->max_width;
                        }
                    }

                    if (isset($e)) {
                        $nb=max($nb,$this->NbLines($this->max_width,$e));
                    }

                    $h=$h*$nb;

                    if ($x + $this->GetStringWidth($e) >= ($this->max_width + $this->initial_x)) {
                        $x = $this->initial_x;
                    }

                    if ($e != "" && $e != "\n") {


                        if ($this->GetStringWidth($e) > $this->max_width) {
                            $this->SetX($x);
                            $this->MultiCell($w,($h / $nb),$e,0,$this->fontalign,0);
                        } else {
                            $this->SetXY($x,$y);
                            $this->Cell($w,$h,$e,0,0,$this->fontalign,0);
                            $this->SetX($x + $this->GetStringWidth($e));
                            $this->SetY($y + $h);
                        }
                    }
                }
            }
            else
            {
                //Tag
                if($e[0]=='/') {
                    $this->CloseTag(strtoupper(substr($e,1)));

                    if (strtoupper(substr($e,1)) == "TR") {
                        $this->Row($columns,$tag);
                        $columns = array();
                    }

                } else {
                    //Extract attributes
                    $a2=explode(' ',$e);
                    $tag=strtoupper(array_shift($a2));
                    $attr=array();

                    if ($a[$i+2] == "strong") {
                        $attr['FONT-TYPE'] = "B";
                    }

                    foreach($a2 as $v)
                    {
                        if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3))
                            $attr[strtoupper($a3[1])]=$a3[2];
                    }

                    $this->OpenTag($tag, $attr, $e, $this->max_width, $this->max_height);

                }
            }
        }
    }

    function OpenTag($tag, $attr, $e, $max_width, $max_height)
    {
        //Opening tag
        switch($tag){

            case 'DIV':
                break;

            case 'LI':
                break;

            case 'UL':
                $this->listbegin = true;
                $this->listtype = "ul";
                $this->listnumber = 0;
                break;

            case 'OL':
                $this->listbegin = true;
                $this->listtype = "ol";
                $this->listnumber = 0;
                break;

            case 'SUP':
                if( !empty($attr['SUP']) ) {
                    //Set current font to 6pt
                    $this->SetFont('','',6);
                    //Start 125cm plus width of cell to the right of left margin
                    //Superscript "1"
                    $this->Cell(2,2,$attr['SUP'],0,0,'L');
                }
                break;

            case 'TABLE': // TABLE-BEGIN
                $this->Ln(0);
                $this->tableborder=1;

                preg_match('/(style=".?.*")/', $e, $styles);

                if (isset($styles[0])) {

                    preg_match('/width: .*.;/', $styles[0], $width);
                    $width = str_replace(['width: ',';',"%",'px'],"",$width);
                    if (isset($width[0])) {
                        $attr['WIDTH'] = floatval($width[0]);
                    }

                    preg_match('/margin-left: .*.;/', $styles[0], $margin_left);
                    $margin_left = str_replace(['margin-left: ',';',"%",'px',"D","(",")","calc"],"",$margin_left);
                    if (isset($margin_left[0])) {
                        $attr['MARGIN-LEFT'] = floatval($margin_left[0]);
                    }

                    preg_match('/margin-right: .*.;/', $styles[0], $margin_right);
                    $margin_right = str_replace(['margin-right: ',';',"%",'px',"(",")","calc"],"",$margin_right);
                    if (isset($margin_right[0])) {
                        $attr['MARGIN-RIGHT'] = floatval($margin_right[0]);
                    }

                }

                $this->margin_left = (isset($attr['MARGIN-LEFT']) ? ($this->max_width / 100) * $attr['MARGIN-LEFT'] : 0);
                $this->margin_right = (isset($attr['MARGIN-RIGHT']) ? ($this->max_width / 100) * $attr['MARGIN-RIGHT'] : 0);

                break;
            case 'TR': //TR-BEGIN
                break;
            case 'TH': // TH-BEGIN
            case 'TD': // TD-BEGIN
                preg_match('/(style=".?.*")/', $e, $styles);

                if (isset($styles[0])) {
                    $value = $styles[0];
                    preg_match('/width: (.*.)/', $value, $width);
                    if (isset($width[0])) {
                        $width = str_replace(['width: ',';',"%",'px'],"",$width);
                        $width = $width[0];
                    }

                    preg_match('/height: .*./', $value, $height);
                    $height = str_replace(['height: ',';',"%",'px'],"",$height);
                    if (isset($height[0])) {
                        $attr['HEIGHT'] = floatval($height[0]);
                    }
                }

                if(isset($width)) {
                    $this->tdwidth=floatval($width);
                } else {
                    $this->tdwidth=false;
                }

                if( !empty($attr['HEIGHT']) ) $this->tdheight=($attr['HEIGHT']);
                else $this->tdheight=6; // Set to your own height if you need bigger fixed cells

                if (isset($styles[0])) {
                    $style = $styles[0];

                    // TEXT-ALIGN
                    preg_match('/text-align: .*?.;/', $style, $text_align);

                    if (isset($text_align[0])) {
                        $text_align = preg_replace('/text-align: /',"",$text_align);
                        $text_align = str_replace(str_split('\\/:; *?"<>|.-'),"",$text_align);

                        if (isset($text_align[0])) {
                            switch ($text_align[0]) {
                                case 'center':
                                    $this->tdalign="C";
                                    break;
                                case 'left':
                                    $this->tdalign="L";
                                    break;
                                case 'right':
                                    $this->tdalign="R";
                                    break;
                            }
                        }
                    }

                    // FONT-FAMILY
                    preg_match('/(font-family:.*?.;) /', $style, $font_family);
                    $font_family = preg_replace('/font-family: /',"",$font_family);
                    if (isset($font_family[0])) {
                        preg_match('/(".*.")/', $font_family[0], $font_family);
                        if (isset($font_family[0])) {
                            $font_family = preg_replace('/"/', '', $font_family[0]);
                            $font_family = preg_split('/ /', $font_family);
                            $font_family = strtolower($font_family[0]);
                        }
                    }

                    // FONT-COLOR
                    preg_match('/color: rgb(.*.);/', $style, $font_color);
                    if (isset($font_color[0])) {
                        $font_color = preg_split("/,/",$font_color[1]);
                    }

                    if (isset($font_color[0]) && $font_color!='') {
                        foreach ($font_color as $key => $value) {
                            $font_color[$key] = preg_replace('/\D/', '', $value);
                        }
                        $this->SetTextColor(intval($font_color[0]),intval($font_color[1]),intval($font_color[2]));
                        $this->issetcolor=true;
                    }

                    // FONT-SIZE
                    preg_match('/font-size: .*?.;/', $style, $font_size);
                    if (isset($font_size)) {
                        $font_size = str_replace(str_split('\\/:; *?"<>|.-'),"",$font_size);
                    }

                    if (isset($font_size[0])) {
                        preg_match('!\d+!', $font_size[0], $font_size);
                        if (isset($font_size[0])) {
                            $font_size = explode(",", $font_size[0]);
                            $font_size = intval($font_size[0]);
                        }
                    }

                    if (isset($font_family)) {
                        if (!in_array($font_family, $this->fontList)) {
                            $font_family = "arial";
                        }
                    }

                    if (isset($font_size)) {
                        $font_size = intval($font_size);
                    } else {
                        $font_size = 10;
                    }

                    if (isset($attr['FONT-TYPE'])) {
                        $font_type = $attr['FONT-TYPE'];
                        $this->fonttype = $font_type;
                        // $this->SetStyle('B',true);
                    } else {
                        $font_type = '';
                    }

                    $this->SetFont($font_family,$font_type,$font_size);
                    $this->issetfont=true;
                }

                $this->issetalign=true;

                if( !empty($attr['BGCOLOR']) ) {
                    $coul=hex2dec($attr['BGCOLOR']);
                        $this->SetFillColor($coul['R'],$coul['G'],$coul['B']);
                        $this->tdbgcolor=true;
                    }
                $this->tdbegin=true;
                break;

            case 'HR':
                $x = $this->GetX();
                $y = $this->GetY();
                if( !empty($attr['WIDTH']) )
                    $width = $attr['WIDTH'];
                else
                    $width = $this->initial_x + $this->max_width;

                $this->Ln(1);
                $this->SetLineWidth(0.2);
                $this->Line($this->initial_x,$y,$width,$y);
                $this->SetLineWidth(0.2);
                $this->Ln(1);
                // $this->AcceptPageBreak();
                break;
            case 'STRONG':
                $this->SetStyle('B',true);
                break;
            case 'EM':
                $this->SetStyle('I',true);
                break;
            case 'B':
            case 'I':
            case 'U':
                $this->SetStyle('B',true);
                break;
            case 'A':
                $this->HREF=$attr['HREF'];
                break;
            case 'IMG':
                preg_match('/(style=".?.*")/', $e, $styles);

                if (isset($styles[0])) {
                    $value = $styles[0];
                    preg_match('/width: (.*.);/', $value, $width);
                    if (isset($width[0])) {
                        $width = str_replace(['width: ',';',"%",'px'],"",$width);
                        $width = $width[0];
                        $attr['WIDTH'] = floatval($width);
                    }

                    preg_match('/height: .*./', $value, $height);
                    $height = str_replace(['height: ',';',"%",'px'],"",$height);
                    if (isset($height[0])) {
                        $attr['HEIGHT'] = floatval($height[0]);
                    }
                }

                $anexo = get_name_of_img_tag($attr['SRC']);

                $anexo = Anexo::where('nome',$anexo)->first();

                if (!$anexo) {
                    break;
                }

                $tmpName = str_replace(".", "", uniqid(date('sHsisYsmds'),true)) ;

                $tipo = $anexo->tipo_real;

                $tmpFile = storage_path("temp\\".$tmpName.".".$tipo);

                $this->base64_to_file($anexo->data, $tmpFile, $tipo);

                $x = $this->GetX();
                $y = $this->GetY();

                $ratio = 1.5;
                $margin = 8;

                if (isset($attr['CLASS'])) {
                    preg_match('/class="(.*.)"/', $value, $class);
                    $class = str_replace(['class: ',';',"%",'px'],"",$class);
                    if (isset($class[1])) {
                        $attr['CLASS'] = $class[1];
                    }

                    switch ($attr['CLASS']) {
                        case 'fr-fic fr-dib fr-fil':
                            $x = $this->initial_x;
                            break;
                        case 'fr-fic fr-dib fr-fir':
                            if ($this->col == 1) {
                                $x = $this->initial_x + $this->max_width - (px2mm($attr['WIDTH']) / 1.5);
                            } else {
                                $x = $this->initial_x + $this->max_width - (px2mm($attr['WIDTH']) / 1.5);
                            }
                            break;

                        case 'fr-fic fr-dib':
                            if ($this->col == 1) {
                                $x = $this->max_width + ($this->max_width / 2) - ((px2mm($attr['WIDTH']) / $ratio) / 2) + $margin;
                            } else {
                                $x = ($this->max_width / 2) - ((px2mm($attr['WIDTH']) / $ratio) / 2) + $margin;
                            }
                            break;
                    }
                }


                if (!isset($attr['HEIGHT'])) {
                    $image = getimagesize($attr['SRC']);

                    if (isset($attr['WIDTH'])) {
                        if ($image[0] == $image[1]) {
                            $attr['HEIGHT'] = $attr['WIDTH'];
                        }
                    }
                }

                if(isset($attr['SRC']) && (isset($attr['WIDTH']) || isset($attr['HEIGHT']))) {
                    if(!isset($attr['WIDTH']))
                        $attr['WIDTH'] = 0;
                    if(!isset($attr['HEIGHT']))
                        $attr['HEIGHT'] = null;
                    $this->Ln(5);
                    $this->Image($tmpFile, $x, $y + px2mm($attr['HEIGHT']), px2mm($attr['WIDTH']) / $ratio, px2mm($attr['HEIGHT']) / $ratio);

                    unlink($tmpFile);

                    if (isset($attr['HEIGHT'])) {
                        $this->SetXY($this->GetX(),$this->GetY() + px2mm($attr['HEIGHT']) / $ratio);
                    } else {
                        $this->SetXY($this->GetX(),$this->GetY() + px2mm($image[1]) / $ratio);
                    }
                }

                break;
            case 'BLOCKQUOTE':
            case 'BR':
                $this->Ln();
                // $this->AcceptPageBreak();
                break;
            case 'P':
                preg_match('/(style=".?.*")/', $e, $styles);

                // CASO NÃO SEJA USADA ASPAS DUPLAS
                if (empty($styles[0])) {
                    preg_match("/(style='.?.*')/", $e, $styles);
                }

                if (isset($styles[0])) {
                    $style = $styles[0];

                    // FONT-FAMILY
                    preg_match('/(font-family:.*?.;) /', $style, $font_family);
                    $font_family = preg_replace('/font-family: /',"",$font_family);
                    if (isset($font_family[0])) {
                        preg_match('/(".*.")/', $font_family[0], $font_family);
                        if (isset($font_family[0])) {
                            $font_family = preg_replace('/"/', '', $font_family[0]);
                            $font_family = preg_split('/ /', $font_family);
                            $font_family = strtolower($font_family[0]);
                        }
                    }

                    // FONT-COLOR
                    preg_match('/color: rgb(.*.);/', $style, $font_color);
                    if (isset($font_color[0])) {
                        $font_color = preg_split("/,/",$font_color[1]);
                    }

                    if (isset($font_color[0]) && $font_color!='') {
                        foreach ($font_color as $key => $value) {
                            $font_color[$key] = preg_replace('/\D/', '', $value);
                        }
                        $this->SetTextColor(intval($font_color[0]),intval($font_color[1]),intval($font_color[2]));
                        $this->issetcolor=true;
                    }

                    // FONT-SIZE
                    preg_match('/font-size: .*?.;/', $style, $font_size);
                    if (isset($font_size)) {
                        $font_size = str_replace(str_split('\\/:; *?"<>|.-'),"",$font_size);
                    }

                    if (isset($font_size[0])) {
                        preg_match('!\d+!', $font_size[0], $font_size);
                        if (isset($font_size[0])) {
                            $font_size = explode(",", $font_size[0]);
                            $font_size = intval($font_size[0]);
                        }
                    }


                    if (isset($font_family)) {
                        if (!in_array($font_family, $this->fontList)) {
                            $font_family = "arial";
                        }
                    }

                    if (isset($font_size)) {
                        $font_size = intval($font_size);
                    } else {
                        $font_size = 8;
                    }

                    $this->SetFont($font_family,'',$font_size);
                    $this->issetfont=true;

                } else {
                    $this->SetFont($this->fontList[0],'',8);
                    $this->issetfont=true;
                }
                break;
            case 'SPAN':
                preg_match('/(style=".?.*")/', $e, $styles);

                // CASO NÃO SEJA USADA ASPAS DUPLAS
                if (empty($styles[0])) {
                    preg_match("/(style='.?.*')/", $e, $styles);
                }

                if (isset($styles[0])) {
                    $style = $styles[0];

                    // FONT-FAMILY
                    preg_match('/(font-family:.*?.), /', $style, $font_family);
                    $font_family = preg_replace('/font-family: /',"",$font_family);
                    if (isset($font_family[1])) {
                        if (isset($font_family[1])) {
                            $font_family = preg_replace('/"/', '', $font_family[1]);
                            $font_family = preg_split('/ /', $font_family);
                            $font_family = strtolower($font_family[0]);
                        }
                    }

                    // FONT-COLOR
                    preg_match('/color: rgb(.*.);/', $style, $font_color);
                    if (isset($font_color[0])) {
                        $font_color = preg_split("/,/",$font_color[1]);
                    }

                    if (isset($font_color[0]) && $font_color!='') {
                        foreach ($font_color as $key => $value) {
                            $font_color[$key] = preg_replace('/\D/', '', $value);
                        }
                        $this->SetTextColor(intval($font_color[0]),intval($font_color[1]),intval($font_color[2]));
                        $this->issetcolor=true;
                    }

                    // FONT-SIZE
                    preg_match('/font-size: .*?.;/', $style, $font_size);
                    if (isset($font_size)) {
                        $font_size = str_replace(str_split('\\/:; *?"<>|.-'),"",$font_size);
                    }

                    if (isset($font_size[0])) {
                        preg_match('!\d+!', $font_size[0], $font_size);
                        if (isset($font_size[0])) {
                            $font_size = explode(",", $font_size[0]);
                            $font_size = intval($font_size[0]);
                        }
                    }

                    if (isset($font_family)) {
                        if (in_array($font_family, $this->fontList)) {
                        } elseif (!in_array($font_family, $this->fontList)) {
                            $font_family = "arial";
                        }
                    }

                    if (isset($font_size)) {
                        $font_size = intval($font_size);
                    } else {
                        $font_size = 8;
                    }

                    $this->SetFont($font_family,'',$font_size);
                    $this->issetfont=true;

                }
                break;
            case 'FONT':
                if (isset($attr['COLOR']) && $attr['COLOR']!='') {
                    $coul=hex2dec($attr['COLOR']);
                    $this->SetTextColor($coul['R'],$coul['G'],$coul['B']);
                    $this->issetcolor=true;
                }
                if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontList)) {
                    $this->SetFont(strtolower($attr['FACE']));
                    $this->issetfont=true;
                }
                if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontList) && isset($attr['SIZE']) && $attr['SIZE']!='') {
                    $this->SetFont(strtolower($attr['FACE']),'',$attr['SIZE']);
                    $this->issetfont=true;
                }
                break;
        }
    }

    function CloseTag($tag)
    {
        //Closing tag
        if($tag=='OL' || $tag=='UL') {
            $this->listbegin = false;
            $this->listtype = false;
            $this->listnumber = 0;
            $this->Ln(2);
            $this->AcceptPageBreak();
        }

        if($tag=='SUP') {
        }

        if($tag=='TD' || $tag=='TH') { // TD-END
            $this->tdbegin=false;
            $this->tdwidth=0;
            $this->tdheight=0;
            $this->tdalign="L";
            $this->tdbgcolor=false;
            $this->issetalign=false;
            $this->issetfont=false;
            $this->fonttype="";
        }
        if($tag=='TR') { // TR-END
            $this->Ln(0);
            // $this->AcceptPageBreak();
        }
        if($tag=='TABLE') { // TABLE-END
            $this->Ln(0);
            // $this->AcceptPageBreak();
            $this->tableborder=0;
            $this->margin_left=0;
            $this->margin_right=0;
        }

        if($tag=='P')
            $this->Ln(0);
            $this->issetalign=false;
            $this->fontalign="L";

            if ($this->issetcolor==true) {
                $this->SetTextColor(0);
            }

            if ($this->issetfont) {
                $this->SetFont('arial','',8);
                $this->issetfont=false;
            }
        if($tag=='STRONG')
            $tag='B';
        if($tag=='EM')
            $tag='I';
        if($tag=='B' || $tag=='I' || $tag=='U')
            $this->SetStyle($tag,false);
        if($tag=='A')
            $this->HREF='';
        if($tag=='FONT' || $tag=='SPAN' ){
            if ($this->issetcolor==true) {
                $this->SetTextColor(0);
            }

            if ($this->issetfont) {
                $this->SetFont('arial','',8);
                $this->issetfont=false;
            }
        }
    }

    function SetStyle($tag, $enable)
    {
        //Modify style and select corresponding font
        $this->$tag+=($enable ? 1 : -1);
        $style='';
        foreach(array('B','I','U') as $s) {
            if($this->$s>0)
                $style.=$s;
        }
        $this->SetFont('',$style);
    }

    function PutLink($URL, $txt)
    {
        $w = $this->GetStringWidth($txt) + 2;
        $h = ($this->FontSize * 2);
        $x = $this->initial_x;
        $this->SetX($x);
        $this->SetTextColor(0,0,255);
        $this->SetStyle('U',true);
        $this->Cell($w,$h,$txt,0,5,0,0,$URL);
        $this->SetStyle('U',false);
        $this->SetTextColor(0);
    }

    function SetCol($col)
    {
        // Mudar de coluna
        $this->col = $col;
        $x = $this->initial_x+$col*($this->max_width);
        $this->max_width = $this->max_width;
        $this->SetLeftMargin($x);
        $this->SetX($x);
    }

    function AcceptPageBreak($y=null)
    {
        if (!$y) {
            $y = $this->GetY();
        }

        //esquema de 2 colunas
        if($this->col<1) {
            // Avança para a próxima coluna
            $this->SetCol($this->col+1);
            $this->SetY($y);
            return false; //Não quebra a página
        } else {
            // Volta para a primeira coluna e quebra a página
            $this->SetCol(0);
            return true;
        }
    }

    function MultiCellBltArray($w, $h, $blt_array, $border=0, $align='J', $fill=false)
        {
            if (!is_array($blt_array))
            {
                die('MultiCellBltArray requires an array with the following keys: bullet,margin,text,indent,spacer');
                exit;
            }

            //Save x
            $bak_x = $this->initial_x + 2;
            $this->SetX($bak_x);

            for ($i=0; $i<sizeof($blt_array['text']); $i++)
            {
                //Get bullet width including margin
                $blt_width = $this->GetStringWidth($blt_array['bullet'] . $blt_array['margin'])+$this->cMargin*2;


                //Output indent
                if ($blt_array['indent'] > 0)
                    $this->Cell($blt_array['indent']);

                //Output bullet
                $this->Cell($blt_width,$h,$blt_array['bullet'] . $blt_array['margin'],0,'',$fill);

                //Output text
                $this->MultiCell($w-$blt_width,$h,$blt_array['text'][$i],$border,$align,$fill);

                $y = $this->GetY();
                $x = $this->GetX();
                $w = $this->GetStringWidth($w);

                if ($x + $w >= ($this->max_width + $this->initial_x)) {
                    $x = $this->initial_x;
                    $this->SetX($x);
                }

                //Insert a spacer between items if not the last item
                if ($i != sizeof($blt_array['text'])-1)
                    $this->Ln($h);
                    // $this->AcceptPageBreak($this->GetY() + $h);
                    $this->SetY($this->GetY() + ($h/2));

                //Increment bullet if it's a number
                if (is_numeric($blt_array['bullet']))
                    $blt_array['bullet']++;
            }

            //Restore x
            $this->x = $bak_x;
        }



    function getImage($dataURI){
      $img = explode(',',$dataURI,2);
      $pic = 'data://text/plain;base64,'.$img[1];
      $type = explode("/", explode(':', substr($dataURI, 0, strpos($dataURI, ';')))[1])[1]; // get the image type
      if ($type=="png"||$type=="jpeg"||$type=="gif") return array($pic, $type);
      return false;
    }

    function base64_to_file($base64_string, $output_file,$type) {
        switch ($type) {
            case 'jpeg':
            case 'jpg':
                $this->base64_to_jpeg($base64_string, $output_file);
                break;
            case 'png':
                $this->base64_to_png($base64_string, $output_file);
                break;
        }
    }

    function base64_to_jpeg($base64_string, $output_file) {
        $file = fopen( $output_file, "wb" );
        fwrite($file, base64_decode($base64_string) . "\r\n");
        fclose($file);
        file_put_contents($output_file, $base64_string);
    }

    function base64_to_png($base64_string, $output_file) {
        $exploded = explode(',', $base64_string, 2); // limit to 2 parts, i.e: find the first comma
        $encoded = $exploded[1]; // pick up the 2nd part

        $decoded = base64_decode($encoded);
        $imagemResorce = imagecreatefromstring($decoded);
        imagepng($imagemResorce,$output_file);
    }

    //________________ Fonction encodage et dessin du code 128 _____________________
    function Code128($x, $y, $code, $w, $h) {
        $Aguid = "";                                                                      // Création des guides de choix ABC
        $Bguid = "";
        $Cguid = "";
        for ($i=0; $i < strlen($code); $i++) {
            $needle = substr($code,$i,1);
            $Aguid .= ((strpos($this->Aset,$needle)===false) ? "N" : "O");
            $Bguid .= ((strpos($this->Bset,$needle)===false) ? "N" : "O");
            $Cguid .= ((strpos($this->Cset,$needle)===false) ? "N" : "O");
        }

        $SminiC = "OOOO";
        $IminiC = 4;

        $crypt = "";
        while ($code > "") {
                                                                                        // BOUCLE PRINCIPALE DE CODAGE
            $i = strpos($Cguid,$SminiC);                                                // forçage du jeu C, si possible
            if ($i!==false) {
                $Aguid [$i] = "N";
                $Bguid [$i] = "N";
            }

            if (substr($Cguid,0,$IminiC) == $SminiC) {                                  // jeu C
                $crypt .= chr(($crypt > "") ? $this->JSwap["C"] : $this->JStart["C"]);  // début Cstart, sinon Cswap
                $made = strpos($Cguid,"N");                                             // étendu du set C
                if ($made === false) {
                    $made = strlen($Cguid);
                }
                if (fmod($made,2)==1) {
                    $made--;                                                            // seulement un nombre pair
                }
                for ($i=0; $i < $made; $i += 2) {
                    $crypt .= chr(strval(substr($code,$i,2)));                          // conversion 2 par 2
                }
                $jeu = "C";
            } else {
                $madeA = strpos($Aguid,"N");                                            // étendu du set A
                if ($madeA === false) {
                    $madeA = strlen($Aguid);
                }
                $madeB = strpos($Bguid,"N");                                            // étendu du set B
                if ($madeB === false) {
                    $madeB = strlen($Bguid);
                }
                $made = (($madeA < $madeB) ? $madeB : $madeA );                         // étendu traitée
                $jeu = (($madeA < $madeB) ? "B" : "A" );                                // Jeu en cours

                $crypt .= chr(($crypt > "") ? $this->JSwap[$jeu] : $this->JStart[$jeu]); // début start, sinon swap

                $crypt .= strtr(substr($code, 0,$made), $this->SetFrom[$jeu], $this->SetTo[$jeu]); // conversion selon jeu

            }
            $code = substr($code,$made);                                           // raccourcir légende et guides de la zone traitée
            $Aguid = substr($Aguid,$made);
            $Bguid = substr($Bguid,$made);
            $Cguid = substr($Cguid,$made);
        }                                                                          // FIN BOUCLE PRINCIPALE

        $check = ord($crypt[0]);                                                   // calcul de la somme de contrôle
        for ($i=0; $i<strlen($crypt); $i++) {
            $check += (ord($crypt[$i]) * $i);
        }
        $check %= 103;

        $crypt .= chr($check) . chr(106) . chr(107);                               // Chaine cryptée complète

        $i = (strlen($crypt) * 11) - 8;                                            // calcul de la largeur du module
        $modul = $w/$i;

        for ($i=0; $i<strlen($crypt); $i++) {                                      // BOUCLE D'IMPRESSION
            $c = $this->T128[ord($crypt[$i])];
            for ($j=0; $j<count($c); $j++) {
                $this->Rect($x,$y,$c[$j]*$modul,$h,"F");
                $x += ($c[$j++]+$c[$j])*$modul;
            }
        }
    }

}
