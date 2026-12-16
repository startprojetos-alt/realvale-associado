<?php

namespace App\Utils;

use setasign\Fpdi\Fpdi;

//function hex2dec
//returns an associative array (keys: R,G,B) from
//a hex html code (e.g. #3FE5AA)
function hex2dec($couleur = "#000000")
{
  $R = substr($couleur, 1, 2);
  $rouge = hexdec($R);
  $V = substr($couleur, 3, 2);
  $vert = hexdec($V);
  $B = substr($couleur, 5, 2);
  $bleu = hexdec($B);
  $tbl_couleur = array();
  $tbl_couleur['R'] = $rouge;
  $tbl_couleur['V'] = $vert;
  $tbl_couleur['B'] = $bleu;
  return $tbl_couleur;
}

//conversion pixel -> millimeter at 72 dpi
function px2mm($px)
{
  return $px * 25.4 / 72;
}

function txtentities($html)
{
  $trans = get_html_translation_table(HTML_ENTITIES);
  $trans = array_flip($trans);
  return strtr($html, $trans);
}

class fpdiBase extends Fpdi
{

  protected $B;
  protected $I;
  protected $U;
  protected $HREF;
  protected $fontList;
  protected $issetfont;
  protected $issetcolor;
  var $widths;
  var $aligns;

  function __construct($orientation = 'P', $unit = 'mm', $format = 'A4')
  {
    //Call parent constructor
    parent::__construct($orientation, $unit, $format);
    //Initialization
    $this->B = 0;
    $this->I = 0;
    $this->U = 0;
    $this->HREF = '';
    $this->fontlist = array('arial', 'times', 'courier', 'helvetica', 'symbol');
    $this->issetfont = false;
    $this->issetcolor = false;
  }

  function SetWidths($w)
  {
    //Set the array of column widths
    $this->widths = $w;
  }

  function SetAligns($a)
  {
    //Set the array of column alignments
    $this->aligns = $a;
  }

  function Row($data,$color = false)
  {
    //Calculate the height of the row
    $nb = 0;
    for ($i = 0; $i < count($data); $i++)
      $nb = max($nb, $this->NbLines($this->widths[$i], format_to_pdf( $data[$i])));
    $h = 5 * $nb;
    //Issue a page break first if needed
    $this->CheckPageBreak($h);
    //Draw the cells of the row
    for ($i = 0; $i < count($data); $i++) {
      $w = $this->widths[$i];
      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
      //Save the current position
      $x = $this->GetX();
      $y = $this->GetY();
      //Draw the border
      $this->Rect($x, $y, $w, $h,($color) ? "DF" : "D");
      //Print the text
      $this->MultiCell($w, 5, format_to_pdf( $data[$i]), 0, $a);
      //Put the position to the right of the cell
      $this->SetXY($x + $w, $y);
    }
    //Go to the next line
    $this->Ln($h);
  }

  function CheckPageBreak($h)
  {
    //If the height h would cause an overflow, add a new page immediately
    if ($this->GetY() + $h > $this->PageBreakTrigger)
      $this->AddPage($this->CurOrientation);
  }

  function NbLines($w, $txt)
  {
    //Computes the number of lines a MultiCell of width w will take
    $cw = &$this->CurrentFont['cw'];
    if ($w == 0)
      $w = $this->w - $this->rMargin - $this->x;
    $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
    $s = str_replace("\r", '', $txt);
    $nb = strlen($s);
    if ($nb > 0 and $s[$nb - 1] == "\n")
      $nb--;
    $sep = -1;
    $i = 0;
    $j = 0;
    $l = 0;
    $nl = 1;
    while ($i < $nb) {
      $c = $s[$i];
      if ($c == "\n") {
        $i++;
        $sep = -1;
        $j = $i;
        $l = 0;
        $nl++;
        continue;
      }
      if ($c == ' ')
        $sep = $i;
      $l += $cw[$c];
      if ($l > $wmax) {
        if ($sep == -1) {
          if ($i == $j)
            $i++;
        } else
          $i = $sep + 1;
        $sep = -1;
        $j = $i;
        $l = 0;
        $nl++;
      } else
        $i++;
    }
    return $nl;
  }

  function CellLimit($width,$height,$text,$border,$space = 1,$align = 'L',$colorido = false,$font = null)
  {

    $lengthBase = ($width / 2) + ceil($width / 10);
    if($font){

      switch ($font) {
        case 6:
          $valorBase = 82;
        break;
        case 7:
          $valorBase = 71;
        break;
        case 8:
          $valorBase = 63;
        break;
        case 9:
          $valorBase = 56;
        break;
        case 10:
          $valorBase = 50;
        break;
        case 11:
          $valorBase = 46;
        break;
        case 12:
          $valorBase = 42;
        break;
        case 13:
          $valorBase = 39;
        break;
        case 14:
          $valorBase = 36;
        break;
        case 15:
          $valorBase = 34;
        break;
        case 16:
          $valorBase = 31;
        break;
        case 17:
          $valorBase = 30;
        break;
        case 18:
          $valorBase = 28;
        break;
      }

      $lengthBase = ($valorBase * $width)/ 100;
      // print_r($lengthBase);


      // 100 ========== 82 ========== 6
      // 100 ========== 71 ========== 7
      // 100 ========== 63 ========== 8
      // 100 ========== 56 ========== 9
      // 100 ========== 50 ========== 10
      // 100 ========== 46 ========== 11 
      // 100 ========== 42 ========== 12 
      // 100 ========== 39 ========== 13 
      // 100 ========== 36 ========== 14 
      // 100 ========== 34 ========== 15
      // 100 ========== 31 ========== 16
      // 100 ========== 30 ========== 17
      // 100 ========== 28 ========== 18

      

    }
    if(strlen($text) > $lengthBase){
      $this->Cell($width,$height,substr($text, 0,$lengthBase),$border,$space,$align,$colorido);
    }else{
      $this->Cell($width,$height,$text,$border,$space,$align,$colorido);
    }
  }

  function SetStyle($tag, $enable)
  {
    //Modify style and select corresponding font
    $this->$tag += ($enable ? 1 : -1);
    $style = '';
    foreach (array('B', 'I', 'U') as $s) {
      if ($this->$s > 0)
        $style .= $s;
    }
    $this->SetFont('', $style);
  }

  function PutLink($URL, $txt)
  {
    //Put a hyperlink
    $this->SetTextColor(0, 0, 255);
    $this->SetStyle('U', true);
    $this->Write(5, $txt, $URL);
    $this->SetStyle('U', false);
    $this->SetTextColor(0);
  }
  
  function OpenTag($tag, $attr)
  {
    //Opening tag
    $retorno = true;
    switch ($tag) {
      case 'STRONG':
        $this->SetStyle('B', true);
        break;
      case 'EM':
        $this->SetStyle('I', true);
        break;
      case 'B':
      case 'I':
      case 'U':
        $this->SetStyle($tag, true);
        break;
      case 'A':
        $this->HREF = $attr['HREF'];
        break;
      case 'IMG':
        if (isset($attr['SRC']) && (isset($attr['WIDTH']) || isset($attr['HEIGHT']))) {
          if (!isset($attr['WIDTH'])){
            $attr['WIDTH'] = 100;
          }
          $novoWidth = ((190 * intval(str_replace(["%"],"",$attr['WIDTH'])) ) / 100); 

          if (!isset($attr['HEIGHT'])) {
            $attr['HEIGHT'] = $novoWidth;
          }

          $position = "";
          if (isset($attr['CLASS'])) {
            if (strpos($attr['CLASS'],"fr-fil") !== false) {
              $position = $this->GetX();
            }else if (strpos($attr['CLASS'],"fr-fir") !== false){
              $position = 200 - $novoWidth;
            }else{
              $position = 105 - ($novoWidth / 2);
            }
          }else{
            $position = 105 - ($novoWidth / 2);
          }
          
          $this->Image($attr['SRC'], $position, $this->GetY(), $novoWidth, $attr['HEIGHT']);
          $this->setY($this->GetY() + $attr['HEIGHT']);
        }
        break;
      case 'TR':
      case 'BLOCKQUOTE':
      case 'BR':
        // $this->Ln();
        $retorno = false;
      break;
      case 'P':
        // $this->Ln(5);
        break;
      case 'FONT':
        if (isset($attr['COLOR']) && $attr['COLOR'] != '') {
          $coul = hex2dec($attr['COLOR']);
          $this->SetTextColor($coul['R'], $coul['V'], $coul['B']);
          $this->issetcolor = true;
        }
        if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontlist)) {
          $this->SetFont(strtolower($attr['FACE']));
          $this->issetfont = true;
        }
        break;
    }
    return $retorno;
  }
  
  function CloseTag($tag)
  {
    //Closing tag
    if ($tag == 'STRONG')
      $tag = 'B';
    if ($tag == 'EM')
      $tag = 'I';
    if ($tag == 'B' || $tag == 'I' || $tag == 'U')
      $this->SetStyle($tag, false);
    if ($tag == 'A')
      $this->HREF = '';
    if ($tag == 'FONT') {
      if ($this->issetcolor == true) {
        $this->SetTextColor(0);
      }
      if ($this->issetfont) {
        $this->SetFont('arial');
        $this->issetfont = false;
      }
    }
  }

  function em($word) {
      $word = str_replace("&cent;","¢",$word);
      $word = str_replace("&pound;","£",$word);
      $word = str_replace("&yen;","¥",$word);
      $word = str_replace("&laquo;","«",$word);
      $word = str_replace("&not;","¬",$word);
      $word = str_replace("&macr;","¯",$word);
      $word = str_replace("&ordm;","º",$word);
      $word = str_replace("&plusmn;","±",$word);
      $word = str_replace("&ordf;","ª",$word);
      $word = str_replace("&micro;","µ",$word);
      $word = str_replace("&raquo;","»",$word);
      $word = str_replace("&frac14;","¼",$word);
      $word = str_replace("&frac12;","½",$word);
      $word = str_replace("&iquest;","¿",$word);
      $word = str_replace("&Agrave;","À",$word);
      $word = str_replace("&Aacute;","Á",$word);
      $word = str_replace("&Acirc;","Â",$word);
      $word = str_replace("&Atilde;","Ã",$word);
      $word = str_replace("&Auml;","Ä",$word);
      $word = str_replace("&Aring;","Å",$word);
      $word = str_replace("&AElig;","Æ",$word);
      $word = str_replace("&Ccedil;","Ç",$word);
      $word = str_replace("&Egrave;","È",$word);
      $word = str_replace("&Eacute;","É",$word);
      $word = str_replace("&Ecirc;","Ê",$word);
      $word = str_replace("&Euml;","Ë",$word);
      $word = str_replace("&Igrave;","Ì",$word);
      $word = str_replace("&Iacute;","Í",$word);
      $word = str_replace("&Icirc;","Î",$word);
      $word = str_replace("&Iuml;","Ï",$word);
      $word = str_replace("&ETH;","Ð",$word);
      $word = str_replace("&Ntilde;","Ñ",$word);
      $word = str_replace("&Ograve;","Ò",$word);
      $word = str_replace("&Oacute;","Ó",$word);
      $word = str_replace("&Ocirc;","Ô",$word);
      $word = str_replace("&Otilde;","Õ",$word);
      $word = str_replace("&Ouml;","Ö",$word);
      $word = str_replace("&Oslash;","Ø",$word);
      $word = str_replace("&Ugrave;","Ù",$word);
      $word = str_replace("&Uacute;","Ú",$word);
      $word = str_replace("&Ucirc;","Û",$word);
      $word = str_replace("&Uuml;","Ü",$word);
      $word = str_replace("&Yacute;","Ý",$word);
      $word = str_replace("&THORN;","Þ",$word);
      $word = str_replace("&szlig;","ß",$word);
      $word = str_replace("&agrave;","à",$word);
      $word = str_replace("&aacute;","á",$word);
      $word = str_replace("&acirc;","â",$word);
      $word = str_replace("&atilde;","ã",$word);
      $word = str_replace("&auml;","ä",$word);
      $word = str_replace("&aring;","å",$word);
      $word = str_replace("&aelig;","æ",$word);
      $word = str_replace("&ccedil;","ç",$word);
      $word = str_replace("&egrave;","è",$word);
      $word = str_replace("&eacute;","é",$word);
      $word = str_replace("&ecirc;","ê",$word);
      $word = str_replace("&euml;","ë",$word);
      $word = str_replace("&igrave;","ì",$word);
      $word = str_replace("&iacute;","í",$word);
      $word = str_replace("&icirc;","î",$word);
      $word = str_replace("&iuml;","ï",$word);
      $word = str_replace("&eth;","ð",$word);
      $word = str_replace("&ntilde;","ñ",$word);
      $word = str_replace("&ograve;","ò",$word);
      $word = str_replace("&oacute;","ó",$word);
      $word = str_replace("&ocirc;","ô",$word);
      $word = str_replace("&otilde;","õ",$word);
      $word = str_replace("&ouml;","ö",$word);
      $word = str_replace("&divide;","÷",$word);
      $word = str_replace("&oslash;","ø",$word);
      $word = str_replace("&ugrave;","ù",$word);
      $word = str_replace("&uacute;","ú",$word);
      $word = str_replace("&ucirc;","û",$word);
      $word = str_replace("&uuml;","ü",$word);
      $word = str_replace("&yacute;","ý",$word);
      $word = str_replace("&thorn;","þ",$word);
      $word = str_replace("&yuml;","ÿ",$word);
      $word = str_replace("&nbsp;","",$word);
      return $word;
  }

  function WriteHTML($html)
  {
      // print_r($html);
      //HTML parser
      $html=strip_tags($html,"<b><u><i><a><img><p><br><strong><em><font><tr><blockquote><span>"); //supprime tous les tags sauf ceux reconnus
      $html=str_replace("\n",' ',$html); //remplace retour à la ligne par un espace
      $a=preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE); //éclate la chaîne avec les balises
      $style =  '';
      $class =  '';
      $soma = 0;
      $tagOpen = false;
      foreach($a as $i=>$e){
        
        if($i%2==0){
              if ($tagOpen) {
                if($this->HREF){
                  $this->PutLink($this->HREF,$e);
                }else{
                  $yAtual = $this->getY();
                  $xAtual = $this->getX();
                  $ordem = "L";

                  if(str_contains($style,"text-align: start;") || str_contains($style,"text-align:start;")){
                    $ordem = "L";
                  }
                  if (str_contains($style,"text-align: right;") || str_contains($style,"text-align:right;")) {
                    $ordem = "R";
                  }
                  if (str_contains($style,"text-align: center;") || str_contains($style,"text-align:center;")) {
                    $ordem = "C";
                  }

                  $fonte = "";

                  if(str_contains($style,"font-family: Impact,Charcoal,sans-serif;") || str_contains($style,"font-family:Impact,Charcoal,sans-serif;")){
                    $fonte = "B";
                  }
                  $height = 6;

                  if (str_contains($class,"no-heigth")) {
                    $height = 0;
                  }

                  $width = 190;
                  if (str_contains($class,"md-10")) {
                    $width = 19;
                  }
                  if (str_contains($class,"md-20")) {
                    $width = 38;
                  }
                  if (str_contains($class,"md-30")) {
                    $width = 57;
                  }
                  if (str_contains($class,"md-40")) {
                    $width = 76;
                  }
                  if (str_contains($class,"md-50")) {
                    $width = 95;
                  }
                  if (str_contains($class,"md-60")) {
                    $width = 114;
                  }
                  if (str_contains($class,"md-70")) {
                    $width = 133;
                  }
                  if (str_contains($class,"md-80")) {
                    $width = 152;
                  }
                  if (str_contains($class,"md-90")) {
                    $width = 171;
                  }

                  $border = 0;
                  if (str_contains($class,"border")) {
                    $border = 1;
                  }
                  // print_r("[");
                  // print_r($width);
                  // print_r(",");
                  // print_r($e);
                  // print_r(",");
                  // print_r($ordem);
                  // print_r($style);
                  // print_r("]");
                  $soma = $soma + $width;
                  // var_dump($e);
                  // $this->MultiCell($width, 6, format_to_pdf($e), 1, $ordem);
                  // $this->Cell($width,6,format_to_pdf($e),1,0,$ordem,false);
                  $this->SetFont('Times',$fonte);
                  // print_r("[");
                  // print_r($this->em($e));
                  // print_r("]");
                  $this->MultiCell($width, $height, format_to_pdf($this->em($e)), $border, $ordem);
                  if($soma == 190){
                    // $this->Ln();
                    $soma = 0;
                  }else{
                    $this->setY($yAtual);
                    $this->setX($xAtual + $width);
                  }
                }
              }
          }else{
              //Tag
              if($e[0]=='/'){
                $tagOpen = false;
                $this->CloseTag(strtoupper(substr($e,1)));
                $class = "";
                $style = "";
              }else{
                  $class = "";
                  //Extract attributes
                  $a2=explode(' ',$e);
                  $tag=strtoupper(array_shift($a2));
                  $attr=array();
                  $fimClass = true;

                  if (str_contains($e,"class='")) {
                    $classes = $a2=explode("class='",$e);
                    $class = $class . " " . explode("'",$classes[1])[0];
                  }

                  if (str_contains($e,'class="')) {
                    $classes = $a2=explode('class="',$e);
                    $class = $class . " " . explode('"',$classes[1])[0];
                  }

                  if (str_contains($e,"style='")) {
                    $styleBase = $a2=explode("style='",$e);
                    $style = $style . " " . explode("'",$styleBase[1])[0];
                  }

                  if (str_contains($e,'style="')) {
                    $styleBase = $a2=explode('style="',$e);
                    $style = $style . " " . explode('"',$styleBase[1])[0];
                  }

                  if (str_contains($e,'strong')) {
                    $style = $style . " font-family: Impact,Charcoal,sans-serif;";
                  }


                  
                  // foreach($a2 as $v){
                  //     if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3)){
                  //       $attr[strtoupper($a3[1])]=$a3[2];
                  //     }
                      
                  //     if(strlen($style) > 1){
                  //       if (!strpos($style,";")) {
                  //         $style = $style . $v;
                  //       }
                  //     }
                      
                  //     if(strlen($class) > 1){
                  //       if($fimClass){
                  //         $class = $class . " " . str_replace(['"'],"",$v);
                  //       }
                  //       if (!strpos($style,'"')) {
                  //         $fimClass = false;
                  //       }
                  //     }

                  //     if(strpos($v,"style") !== false){
                  //       // print_r("{");
                  //       // print_r($v);
                  //       // print_r("}");
                  //       $style = $v;
                  //     }

                  //     if(strpos($v,"class") !== false){
                  //       $class = str_replace(['class="'],"",$v);
                  //     }
                  // }
                  
                  if ($class) {
                    $attr[strtoupper("class")] = $class;
                  }

                  if($style){
                    if (strpos(str_replace(['style="',';"'],"",$style),"width") !== false) {
                      $styles = explode(";",str_replace(['style="',';"'],"",$style));
                      
                      if (!isset($attr[strtoupper("width")]) || !isset($attr[strtoupper("heigth")])) {
                        foreach ($styles as $styl) {
                          if(strpos($styl,"width") !== false){
                            if (!isset($attr[strtoupper("width")])) {
                              $attr[strtoupper("width")] = str_replace(['width:','px'],"",$styl);
                            }
                          }
                          if(strpos($styl,"heigth") !== false){
                            if (!isset($attr[strtoupper("heigth")])) {
                              $attr[strtoupper("heigth")] = str_replace(['heigth:','px'],"",$styl);
                            }
                          }
                        }                      
                      }

                    }
                  }

                    $tagOpen = $this->OpenTag($tag,$attr);
                }
                
            }
        // print_r("]");
      }
  }
  
}
