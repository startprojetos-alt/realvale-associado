<?php

if (!function_exists('debug_on')) {

  function debug_on($valor = false){
    $production = !env_dev();

    if ($production) {
      return false;
    }

    return $valor;
  }
}

if (!function_exists('gerarCpf')) {
  function gerarCpf() {
    $n1 = rand(0, 9);
    $n2 = rand(0, 9);
    $n3 = rand(0, 9);
    $n4 = rand(0, 9);
    $n5 = rand(0, 9);
    $n6 = rand(0, 9);
    $n7 = rand(0, 9);
    $n8 = rand(0, 9);
    $n9 = rand(0, 9);
    $d1 = $n9 * 2 + $n8 * 3 + $n7 * 4 + $n6 * 5 + $n5 * 6 + $n4 * 7 + $n3 * 8 + $n2 * 9 + $n1 * 10;
    $d1 = 11 - (fmod($d1, 11));
    if ($d1 >= 10) {
      $d1 = 0;
    }
    $d2 = $d1 * 2 + $n9 * 3 + $n8 * 4 + $n7 * 5 + $n6 * 6 + $n5 * 7 + $n4 * 8 + $n3 * 9 + $n2 * 10 + $n1 * 11;
    $d2 = 11 - (fmod($d2, 11));
    if ($d2 >= 10) {
      $d2 = 0;
    }
    $retorno = '' . $n1 . $n2 . $n3 . $n4 . $n5 . $n6 . $n7 . $n8 . $n9 . $d1 . $d2;
    return $retorno;
  }
}

if (!function_exists('brancos')) {
  function brancos($length) {
    return str_pad("", $length, " ");
  }
}

if (!function_exists('gerarCnpj')) {
  function gerarCnpj() {
    $n1 = rand(0, 9);
    $n2 = rand(0, 9);
    $n3 = rand(0, 9);
    $n4 = rand(0, 9);
    $n5 = rand(0, 9);
    $n6 = rand(0, 9);
    $n7 = rand(0, 9);
    $n8 = rand(0, 9);
    $n9 = 0;
    $n10 = 0;
    $n11 = 0;
    $n12 = 1;
    $d1 = $n12 * 2 + $n11 * 3 + $n10 * 4 + $n9 * 5 + $n8 * 6 + $n7 * 7 + $n6 * 8 + $n5 * 9 + $n4 * 2 + $n3 * 3 + $n2 * 4 + $n1 * 5;
    $d1 = 11 - (fmod($d1, 11) );
    if ($d1 >= 10) {
        $d1 = 0;
    }
    $d2 = $d1 * 2 + $n12 * 3 + $n11 * 4 + $n10 * 5 + $n9 * 6 + $n8 * 7 + $n7 * 8 + $n6 * 9 + $n5 * 2 + $n4 * 3 + $n3 * 4 + $n2 * 5 + $n1 * 6;
    $d2 = 11 - (fmod($d2, 11) );
    if ($d2 >= 10) {
        $d2 = 0;
    }
    $retorno = '' . $n1 . $n2 . $n3 . $n4 . $n5 . $n6 . $n7 . $n8 . $n9 . $n10 . $n11 . $n12 . $d1 . $d2;
    return $retorno;
  }
}

if (!function_exists('teste')) {
    function teste($coisa)
    {
      var_dump($coisa);
    }
}

if (!function_exists('constante')) {
    function constante($alias)
    {
      return "depreciado";
    }
}

if (!function_exists('regras_mensagens')) {
    function regras_mensagens($model, $regras)
    {
      $retorno = [];

      foreach ($regras as $key => $value) {

        if (is_array($value)) {
          throw new Exception("codigo de validação do model mal configurado no validationRules", 500);
        }

        $valores = explode("|",$value);
        foreach ($valores as $valor) {
          switch ($valor) {
            case 'required':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.necessario";
            break;
            case 'numeric':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.numerico";
            break;
            case 'boolean':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.booleano";
            break;
            case 'after_or_equal':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.depoisOuIgual";
            break;
            case 'accepted':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.aceitavel";
            break;
            case 'active_url':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.urlAtiva";
            break;
            case 'after':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.depois";
            break;
            case 'alpha':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.alpha";
            break;
            case 'alpha_dash':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.alphaDash";
            break;
            case 'alpha_num':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.alphaNum";
            break;
            case 'array':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.array";
            break;
            case 'before':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.antes";
            break;
            case 'before_or_equal':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.antesOuIgual";
            break;
            case 'between':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.entre";
            break;
            case 'confirmed':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.confirmado";
            break;
            case 'date':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.dia";
            break;
            case 'date_equals':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.diaIgual";
            break;
            case 'date_format':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.diaFormatado";
            break;
            case 'different':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.diferente";
            break;
            case 'digits_between':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.digitadoEntre";
            break;
            case 'distinct':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.distinto";
            break;
            case 'email':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.email";
            break;
            case 'ends_with':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.comFins";
            break;
            case 'file':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.arquivo";
            break;
            case 'filled':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.preenchido";
            break;
            case 'mimetypes':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.tipoMimica";
            break;
            case 'present':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.presente";
            break;
            case 'same':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.mesmo";
            break;
            case 'size':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.tamanho";
            break;
            case 'string':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.string";
            break;
            case 'unique':
              $valorRetorno = "{$key}.{$valor}";
              $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.unico";
            break;

            default:
              if($valor != "bail"){
                $mx = explode(":",$valor);
                switch ($mx[0]) {
                  case 'max':
                    $valorRetorno = "{$key}.max";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.maximo#{$valorVariaveil}";
                  break;
                  case 'min':
                    $valorRetorno = "{$key}.min";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.minimo#{$valorVariaveil}";
                  break;
                  case 'unique':
                    $valorRetorno = "{$key}.unique";
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.unico";
                  break;
                  case 'before_or_equal':
                    $valorRetorno = "{$key}.before_or_equal";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.antesOuIgual#{$valorVariaveil}";
                  break;
                  case 'after_or_equal':
                    $valorRetorno = "{$key}.after_or_equal";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.depoisOuIgual#{$valorVariaveil}";
                  break;
                  case 'after':
                    $valorRetorno = "{$key}.after";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.depois#{$valorVariaveil}";
                  break;
                  case 'before':
                    $valorRetorno = "{$key}.before";
                    $valorVariaveil = $mx[1];
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.antes#{$valorVariaveil}";
                  break;
                  default:
                    $nomeVariaveil = $mx[0];
                    $valorRetorno = "{$key}.{$nomeVariaveil}";
                    $retorno[$valorRetorno] = "backEnd.validacao.{$model}.{$key}.{$nomeVariaveil}";
                  break;
                }
              }
            break;
          }
        }
       }
      return $retorno;
    }
}

if (!function_exists('regras_validacao')) {
    function regras_validacao($model,$tipo = null)
    {
      $regras = @include app_path('Http/Validator/validationRules.php');
      if (!isset($regras[$model])) {
        throw new Exception("backEnd.erro.falha.validacao.ausente#".$model);
      }else{
        if($tipo){
          if(isset($regras[$model][$tipo])){
            return $regras[$model][$tipo];
          }else{
            return $regras[$model];
          }
        }else{
          return $regras[$model];
        }
      }
    }
}

if (!function_exists('mail_on')) {
    function mail_on($situacao = false)
    {
      if ($situacao) {
        return $situacao;
      } else {
        return App\EmailsEnviados::MAIL_ON;
      }
    }
}

if (!function_exists('env_dev')) {
    function env_dev($off = false)
    {
      if ($off) {
        return false;
      }

      // s_log("App::environment ".App::environment());

      if (App::environment() == "production" || App::environment() == "staging") {
        return false;
      }else{
        return true;
      }
    }
}

if (!function_exists('env_staging')) {
    function env_staging($off = false)
    {
      if ($off) {
        return false;
      }

      if (App::environment() == "staging") {
        return true;
      }else{
        return false;
      }
    }
}

if (!function_exists('env_production')) {
    function env_production($off = false)
    {
      if ($off) {
        return false;
      }

      if (App::environment() == "production") {
        return true;
      }else{
        return false;
      }
    }
}

if (!function_exists('format_to_string')) {
    function format_to_string($thing)
    {
      switch (gettype($thing)) {
        case 'boolean': // "boolean"
          return $thing;
        case 'integer': // "integer"
          return $thing;
        case 'double': // "double" (por razões históricas "double" é é retornado no caso de float, e não simplesmente "float")
          return $thing;
        case 'string': // "string"
          return $thing;
        case 'array': // "array"
          return json_encode($thing);
        case 'object': // "object"
          return json_encode($thing);
        case 'resource': // "resource"
          return "recurso";
        case 'NULL': // "NULL"
          return '';
        case 'unknown type': // "unknown type"
          return '';
        default:
          return json_encode($thing);
          break;
      }
    }
}

if (!function_exists('s_log')) {
    function s_log($text, $tipe = 'info' )
    {
      if (!is_string($text)) {
        $text = format_to_string($text);
      }

      if (true) {
        Illuminate\Support\Facades\Log::{$tipe}($text);
      }
    }
}

if (!function_exists('_log')) {
    function _log()
    {
      $logs = func_get_args();

      foreach ($logs as $log) {
        s_log($log);
      }
    }
}

if (!function_exists('mensagemErro')) {
  function mensagemErro(){

  }
}

if (!function_exists('mensagemFinal')) {
  function mensagemFinal($tipo){
    $mensage = Illuminate\Support\Facades\Config::get("errorsMensage");
    if (isset($mensage[$tipo])) {
      return $mensage[$tipo];
    }else{
      return "Erro no servidor.";
    }
  }
}

if (!function_exists('gerarNomesDinamicos')) {
  function gerarNomesDinamicos($nomeInput = null){

    if (!$nomeInput) {
      throw new  Exception("backEnd.erro.funcao.nome");
    }

    if (!ctype_upper($nomeInput)) {
      $novoNome = '';
      foreach (str_split($nomeInput) as $index => $letra) {
        if (ctype_upper($letra) && $index != 0) {
          $novoNome .= "_".strtolower($letra);
        }else{
          $novoNome .= strtolower($letra);
        }
      }
      $nomeInput = $novoNome;
      unset($novoNome);
    }

    $nome = str_replace(['-',"_"]," ", $nomeInput);

    $inflector = new App\Utils\Inflector;

    $nomePlural =  $inflector->pluralize($nome) ;

    $nomePrimeiraMaiuscula = ucwords($nome,' ');

    $nomeCapitalizadoPrimeiraMinuscula = $nomePrimeiraMaiuscula;
    $nomeCapitalizadoPrimeiraMinuscula[0] = strtolower( $nomePrimeiraMaiuscula[0] ) ;


    $nomePluralPrimeiraMaiuscula = $inflector->pluralize($nomePrimeiraMaiuscula) ;

    $nomePluralCapitalizadoPrimeiraMinuscula = $nomePluralPrimeiraMaiuscula;
    $nomePluralCapitalizadoPrimeiraMinuscula[0] = strtolower( $nomePluralPrimeiraMaiuscula[0] ) ;

    return array(
      "nome" => str_replace(" ","_", $nome ),
      "nome_primeira_maiuscula" => str_replace(" ","_",$nomePrimeiraMaiuscula),
      "nome_plural" => str_replace(" ","_",$nomePlural),
      "nome_plural_primeira_maiuscula" => str_replace(" ","_",$nomePluralPrimeiraMaiuscula),
      "nome_capitalizado" => str_replace(" ","", $nomeCapitalizadoPrimeiraMinuscula ),
      "nome_primeira_maiuscula_capitalizado" => str_replace(" ","",$nomePrimeiraMaiuscula),
      "nome_plural_capitalizado" => str_replace(" ","",$nomePluralCapitalizadoPrimeiraMinuscula),
      "nome_plural_primeira_maiuscula_capitalizado" => str_replace(" ","",$nomePluralPrimeiraMaiuscula)
    );

  }
}

if (!function_exists('subGenerico')) {
  function subGenerico($string,$nomes){

    $fase_1 = str_replace('Generico_primeria_maiuscula', $nomes['nome_primeira_maiuscula_capitalizado'], $stub);

    $fase_x = str_replace('Generico_plural', $nomes['nome_plural_primeira_maiuscula_capitalizado'], $fase_1);
    $fase_2 = str_replace('Generico_', $nomes['nome_capitalizado'], $fase_x);
    $retorno = str_replace('App\console\commands\modules_files', 'App\Http\Controllers', $fase_2);

    return $retorno;

  }
}

if (!function_exists('error_mensage')) {
  function error_mensage($code){

    return __("messages.$code");

      // $mensagens = include app_path('Utils/code_mensage_erro.php');

      // if (!isset($mensagens[$code])) {
      //   return "backEnd.erro.falha.codigo";
      // }

      // return $mensagens[$code];
  }
}

if (!function_exists('error_code_exist')) {
  function error_code_exist($code){
      $retorno = null;
      $mensagens = include resource_path('lang/'.\App::getLocale().'/messages.php');

      $codeExploded = explode(".", $code);

      if (isset($mensagens[$codeExploded[0]])) {
        $arrayAtual = $mensagens;
      }else{
         return false;
      }

      foreach ($codeExploded as $index => $value) {

        if (!isset($arrayAtual[$value])) {
          return false;
        }else{
          if (is_string($arrayAtual[$value])) {
            return $arrayAtual[$value];
          }else{
            $arrayAtual = $arrayAtual[$value];
          }
        }
      }

  }
}

if (!function_exists('format_ref')) {
  function format_ref($ref){
    $year = floor($ref / 12);
    $month = $ref % 12;
    $formatedYear = 1900 + $year;
    $formatedMonth = str_pad($month+1,2,'0',STR_PAD_LEFT);

    return $formatedMonth."/".$formatedYear;
  }
}

if (!function_exists('parse_ref')) {
  function parse_ref($notFormatedDate){
    list($month, $year) = explode("/", $notFormatedDate);
    return ((intval($year) - 1900) * 12) + intval($month) - 1;
  }
}

if (!function_exists('convert_date_to_ref')) {
  function convert_date_to_ref($formatedRef){
    list($year,$month) = explode("-", $formatedRef);
    return ((intval($year) - 1900) * 12) + intval($month) - 1;
  }
}

if (!function_exists('convert_ref_to_timestamp')) {
  function convert_ref_to_timestamp($referencia,$day = 1){
    list($month,$year) = explode("/", format_ref($referencia));
    $data = mktime(0, 0, 0, (int) $month, (int) $day, (int) $year);

    return $data;
  }
}

if (!function_exists('convert_timestamp_to_ref')) {
  function convert_timestamp_to_ref($timeStap){

    return convert_date_to_ref(date("Y-m",$timeStap));
  }
}

if (!function_exists('time_to_ref')) {
  function time_to_ref($timeStap){

    return convert_timestamp_to_ref($timeStap);
  }
}

if (!function_exists('array_key_last')) {
  function array_key_last(array $array) {
    // 100000 iters: ~0.068 secs
    return key(array_slice($array, -1));
    // 100000 iters: ~0.070 secs
    return key(array_reverse($array));
    // 100000 iters: ~0.088 secs
    return array_keys($array)[count($array) - 1] ?? null;
  }
}

if (!function_exists('get_day_of_week')) {
  function get_day_of_week($data){
    $diaSemana = date('F', strtotime($data));
    $retorno = null;

    switch ($diaSemana) {
      case 'January':
        $retorno = "Janeiro";
      break;

      case 'February':
        $retorno = "Fevereiro";
      break;

      case 'March':
        $retorno = "Março";
      break;

      case 'April':
        $retorno = "Abril";
      break;

      case 'May':
        $retorno = "Maio";
      break;

      case 'June':
        $retorno = "Junho";
      break;

      case 'July':
        $retorno = "Julho";
      break;

      case 'August':
        $retorno = "Agosto";
      break;

      case 'September':
        $retorno = "Setembro";
      break;

      case 'October':
        $retorno = "Outubro";
      break;

      case 'November':
        $retorno = "Novembro";
      break;

      case 'December':
        $retorno = "Dezembro";
      break;
    }

    return $retorno;
  }
}

if (!function_exists('seconds_of_time')) {
  function seconds_of_time($tipe){
    switch ($tipe) {
      case 'hora':
        return 3600;
        break;
      case 'dia':
        return 3600 * 24;
        break;
      case 'mes':
        return 3600 * 24 * 30;
        break;
        default:
        return false;
        break;
    }
  }
}


if (!function_exists('dia_semana_en_to_pt')) {
  function dia_semana_en_to_pt($dia){
    switch ($dia) {
      case 'Mon':
        return 1;
        break;
      case 'Tue':
        return 2;
        break;
      case 'Wed':
        return 3;
        break;
      case 'Thu':
        return 4;
        break;
      case 'Fri':
        return 5;
          break;
      case 'Sat':
        return 6;
        break;
      case 'Sun':
        return 7;
        break;
    }
  }
}

if (!function_exists("gen_char")) {
  function gen_char($qtn = 0,$char = " ") {
    $stringRetorno = "";

    for ($i = $qtn; $i > 0; $i--) {
      $stringRetorno .= (string) $char;
    }

    return $stringRetorno;
  }
}

if (!function_exists("mascara")) {
  function mascara($mask,$str){

    $str = str_replace(" ","",$str);

    // $str = strlen($str) < strlen($mask) ? substr($str, 0, substr_count($mask, "#") ) : substr($str, 0, strlen($mask)) ;
    $str = substr($str, 0, substr_count($mask, "#") );

    for($i=0;$i<strlen($str);$i++){
        $mask[strpos($mask,"#")] = $str[$i];
    }

    if (strpos($mask,"#") !== false) {
      $mask = substr($mask, 0,strpos($mask,"#") - 1 );
    }

    return $mask;
  }
}

if (!function_exists("format_to_pdf")) {
  function format_to_pdf($str){

    if (!is_array($str)) {
      $encoding = mb_detect_encoding($str);

      switch ($encoding) {
        case 'ASCII':
          if (strlen(trim($str))) {
            return $str;
          }else{
            return "";
          }
          break;

        case 'UTF-8':
          return iconv($encoding, 'windows-1252//TRANSLIT', $str);
          break;

        default:
          s_log("Encoding não detectado $encoding");
          break;
      }


      // return mb_convert_encoding($str, 'windows-1252//IGNORE', $encoding);

      // return iconv(mb_detect_encoding($str, mb_detect_order(), false)/*'UTF-8'*/, 'windows-1252//IGNORE', $str);
    }

  }
}

if (!function_exists("__f")) {
  function __f($str){
    return format_to_pdf($str);
  }
}
if (!function_exists("format_porcent")) {
  function format_porcent($value,$cifrao = "%"){

    if ($value === null) {
      return "";
    }

    return $value.$cifrao;
  }
}

if (!function_exists("format_money")) {
  function format_money($value,$cifrao = "R$",$decimais = 2){

    $adicional = ($value < 0) ? "-" : "";
    $arrayResult = null;
    $bigMask = "###.###.###.###.###.###.###.###.###.###.###.###.###.###,##";

    if ($decimais > 2) {
      $addBigMask = "";
      for ($i=0; $i < ($decimais - 2); $i++) {
        $addBigMask = $addBigMask . "#";
      }
      $bigMask = $bigMask . $addBigMask;
    }

    if($value < 0){
      $value = (string) abs($value);
    }

    $value = number_format((float)$value, $decimais, '.', '');

    if (is_string($value)) {

      if (strpos($value, '.') !== false) {

        $arrayResult = explode(".", $value);

        if (isset($arrayResult[1]) && strlen($arrayResult[1]) != $decimais) {
          $arrayResult[1] = str_pad(substr($arrayResult[1], 0,$decimais) , $decimais ,'0');
        }

      }else if (strpos($value, ',') !== false) {

        $arrayResult = explode(",", $value);
        if (isset($arrayResult[1]) && strlen($arrayResult[1]) != $decimais) {

          $arrayResult[1] = str_pad(substr($arrayResult[1], 0,$decimais) , $decimais ,'0');

        }

      } else {

        $arrayResult = [];
        $arrayResult[] = $value;
        $arrayResult[] = "00";

      }

    } else {
      return format_money((string) round($value,$decimais),$cifrao,$decimais);
    }


    $exessoes = [
      '4' => 1,
      '8' => 1,
      '12' => 1,
      '16' => 1,
    ];

    $valorLength = strlen($arrayResult[0]);

    $valorLength += round($valorLength / 3) ? ( round($valorLength / 3) - 1 ) : 0;

    foreach ($exessoes as $val => $mod) {
      if ((int) $valorLength == (int) $val) {
        $valorLength += $mod;
      }
    }

    $retorno = "";

    if ($cifrao) {
      $retorno = $cifrao ." ";
    }

    $retorno = $adicional . mascara(substr($bigMask, ($valorLength + $decimais + 1 ) * -1 ),$arrayResult[0].$arrayResult[1]);

    return $retorno;
  }
}

if (!function_exists("format_cep")) {
  function format_cep($value){
    return substr($value,0,-6) . "." . substr($value,2,-3) . "-" . substr($value,5);

  }
}

if (!function_exists("format_place")) {
  function format_place($value){
    return substr($value,0,-4) . "-" . substr($value,3);
  }
}

if (!function_exists("format_doc")) {
  function format_doc($value){
    $retorno = $value;
    if (strlen($value) == 14) {
      $retorno = substr($value,0,-12) . "." . substr($value,2,-9) . "." . substr($value,5,-6) . "/" . substr($value,8,-2) . "-" . substr($value,12);
    }else if (strlen($value) == 11){
      $retorno = substr($value,0,-8) . "." . substr($value,3,-5) . "." . substr($value,6,-2) . "-" . substr($value,9);
    }
    return $retorno;
  }
}

// if (!function_exists('format_doc')) {
//   function format_doc(String $value) {

//     $value = preg_replace('/D+/', "", $value);

//     if (strlen($value) === 14) {
//       return mascara("##.###.###/####-##",$value);
//     } else if (strlen($value) === 11) {
//       return mascara("###.###.###-##",$value);
//     } else {
//       return "";
//     }
//   }
// }

if (!function_exists("format_tel")) {
  function format_tel($value){
    switch (strlen($value)) {
      case 13:
        $retorno = "+" . substr($value,0,-11) . " (" . substr($value,2,-9) .") " . substr($value,4,-8) . " " . substr($value,5,-4) . "-" . substr($value,9);
      break;
      case 12:
        $retorno = "(" . substr($value,0,-10) . ") " . substr($value,2,-8) . " " . substr($value,4,-4) . "-" . substr($value,8);
      break;
      case 11:
        $retorno = "(" . substr($value,0,-9) . ") " . substr($value,2,-8) . " " . substr($value,3,-4) . "-" . substr($value,7);
      break;
      case 10:
        $retorno = "(" . substr($value,0,-8) . ") " . substr($value,2,-4) . "-" . substr($value,6);
      break;
      case 9:
        $retorno = substr($value,0,-8) . " " . substr($value,1,-4) . "-" . substr($value,5);
      break;
      default:
        $retorno = substr($value,0,-4) . "-" . substr($value,4);
      break;
    }

    return $retorno;
  }
}

if (!function_exists('getEnderecoLinha')) {
    function getEnderecoLinha($endereco = null){

      if ($endereco) {

        $cep = mascara("#####-###",$endereco['cep']);
        $municipio = $endereco['municipio'] ? $endereco['municipio']['nome'] : "";

        if ($endereco['complemento']) {
          return "{$endereco['logradouro']} N° {$endereco['numero']}, {$endereco['complemento']} - {$endereco['bairro']} {$cep} - {$endereco['municipio']['nome']} - {$endereco['estado']['nome']} ";
        } else {
          return "{$endereco['logradouro']} N° {$endereco['numero']} - {$endereco['bairro']} {$cep} - {$endereco['municipio']['nome']} - {$endereco['estado']['nome']} ";
        }

      }else{
        return "Sem Endereço";
      }

    }
}

if (!function_exists('getEnderecoSimples')) {
    function getEnderecoSimples($endereco = null){

      if ($endereco) {

        return "{$endereco->municipio->nome} {$endereco->municipio->estado->sigla}";

      }else{
        return "Sem Endereço";
      }

    }
}

if (!function_exists('getEnderecoLocal')) {
    function getEnderecoLocal($endereco = null){

      if ($endereco) {

        return "{$endereco->logradouro} Nº {$endereco->numero}, {$endereco->bairro} {$endereco->complemento}";

      }else{

        return "Sem Endereço";
      }

    }
}

if (!function_exists("get_name_of_img_tag")) {
  function get_name_of_img_tag(String $imgTag){

    $tempAnexo = preg_replace('/http:\/\/localhost\/sgcweb_api\/public\//', '', $imgTag);
    $tempAnexo = preg_replace('/http:\/\/sgcapi.systemar.net/', '', $tempAnexo);
    $tempAnexo = preg_replace('/<img src="/', '', $tempAnexo);
    $tempAnexo = preg_replace('/storage\/editor\//', '', $tempAnexo);
    return explode('.', $tempAnexo)[0];
  }

}


if (!function_exists('get_chave_relacionamento')) {
    function get_chave_relacionamento($primeiro,$segundo)
    {

      $relacionamentoConfigurados = @include app_path('Utils/RelacionamentoListagem.php');

      if ($relacionamentoConfigurados == false) {
        throw new Exception("Não foi possivel incluir o relacionamentoConfigurados");
      }
      $relacionamento = "join_".$primeiro.'_'.$segundo;

      if (isset($relacionamentoConfigurados[$relacionamento])) {
        return $relacionamentoConfigurados[$relacionamento];
      }else{
        throw new  Exception("ligação do {$relacionamento} nao encontrado");
      }
    }
}

if (!function_exists('getCamposCompleto')) {

  function getCamposCompleto($incluirTabela = false,$campos = [],$tabela = null){
    $retorno = "";

    foreach ($campos as $index => $campo) {

      if ($index != 0) {
        $retorno .= ",";
      }

      if ($incluirTabela && strpos($campo, ".") === false ) {

        $retorno .= $tabela;
        $retorno .= ".";
      }

      $retorno .= $campo;

    }

    return $retorno;
  }

}


if (!function_exists('getCampos')) {

  function getCampos($class = null,$incluirTabela = false,$removerBase = false,$relacionamentos = false){


    if (!defined("$class::CAMPOS")) {
      throw new Exception("faltando constante de campos em: $class", 500);
    }

    if (!defined("$class::TABELA")) {
      throw new Exception("faltando constante de tabela em: $class", 500);
    }

    $campos = $class::CAMPOS;
    $tabela = $class::TABELA;

    if ($removerBase) {

      $remover = ["id",'updated_at','created_at'];

      $campos = array_diff($campos, $remover);
    }

    if ($relacionamentos) {

      if (!defined("$class::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO")) {
        throw new Exception("faltando constante de select de relacionamentos (LISTA_RELACIONAMENTOS_MODEL_ORDENACAO) em: $class", 500);
      }

      if (!defined("$class::LISTA_RELACIONAMENTOS_MODEL")) {
        throw new Exception("faltando constante de select de relacionamentos (LISTA_RELACIONAMENTOS_MODEL) em: $class", 500);
      }

      $camposRelacionamentos = [];
      $lista = $class::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO;
      $todosRelacionamentos = $class::LISTA_RELACIONAMENTOS_MODEL;

      foreach ($lista as $relacionamento => $camposR ) {

        if (!isset($todosRelacionamentos[$relacionamento])) {
          throw new Exception("constante LISTA_RELACIONAMENTOS_MODEL mal configurada faltando $relacionamento", 500);
        }

        $relacionamentoClass = $todosRelacionamentos[$relacionamento];

        $tabelaR = $relacionamentoClass::TABELA;

        foreach ($camposR as $campo) {
          $camposRelacionamentos[] =  "$tabelaR.$campo";
        }

        if (defined("$relacionamentoClass::LISTA_RELACIONAMENTOS_MODEL") && defined("$relacionamentoClass::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO")) {
          $classAtual = $relacionamentoClass;

          do {

            $proximaClass = null;
            foreach ($classAtual::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO as $rel => $relCampos) {

              $relacionamentoClass = $classAtual::LISTA_RELACIONAMENTOS_MODEL[$rel];
              $tabelaRel = $relacionamentoClass::TABELA;

              foreach ($relCampos as $campo) {
                $camposRelacionamentos[] =  "$tabelaRel.$campo";
              }

              if (defined("$proximaClass::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO")) {
                $proximaClass = $relacionamentoClass;
              }

            }

            $classAtual = $proximaClass;

          } while ($classAtual && defined("$classAtual::LISTA_RELACIONAMENTOS_MODEL") && defined("$classAtual::LISTA_RELACIONAMENTOS_MODEL_ORDENACAO") );

        }
      }


      $campos = array_merge($campos,$camposRelacionamentos);
    }


    return getCamposCompleto($incluirTabela,$campos,$tabela);
  }

}

if (!function_exists('object_get_value_by_key')) {

  function object_get_value_by_key($key,$objeto){

    return @$objeto->{$key};
  }

}


if (!function_exists('ano_to_ref_array')) {

  function ano_to_ref_array($ano = "2000"){

    $primeira = parse_ref("01/".$ano);
    $retorno = [$primeira];
    $i = 1;

    while ($i <= 11) {
      $retorno[] = $primeira+$i;
      $i++;
    }

    return $retorno;

  }

}


if (!function_exists('traduzir')) {
  function traduzir($parametro){
    return $parametro;
  }
}

if (!function_exists('getAttributesCollect')) {
  function getAttributesCollect($collectAttribute){
    $parcelasCollect = collect();

    foreach ($collectAttribute as $item) {
      $item['attributes']['id'] = $item['id'] ;

      $parcelasCollect->push($item['attributes']);
    }

    return $parcelasCollect;

  }
}

if (!function_exists('format_memory')) {
  function format_memory($size)
  {
      $unit=array('b','kb','mb','gb','tb','pb');
      return @round($size/pow(1024,($i=floor(log($size,1024)))),2).' '.$unit[$i];
  }
}

if (!function_exists('url_aplicativo')) {
  function url_aplicativo($nameSpace = "")
  {
    $url = concat_url_namespace(config('app.app_url'),$nameSpace);

    return $url;
  }
}

if (!function_exists('url_api')) {
  function url_api($nameSpace = "")
  {
    $url = concat_url_namespace(config('app.url'),$nameSpace);

    return $url;
  }
}

if (!function_exists('concat_url_namespace')) {
  function concat_url_namespace($url = "", $nameSpace = "")
  {

    if ($nameSpace && $url) {

      if ($url[strlen($url) - 1] !== "\\" && $url[strlen($url) - 1] !== "/" ) { // não tem a barra final

        if ($nameSpace[0] !== "\\" && $nameSpace[0] !== "/" ) { // não tem a barra inicial
          $url = $url . "/" . $nameSpace;
        }else{ // tem
          $url = $url . $nameSpace;
        }

      }else {

        if ($nameSpace[0] !== "\\" && $nameSpace[0] !== "/" ) {

          $url = $url . $nameSpace;

        } else {

          $url = substr($url, 0, -1);
          $url = $url . $nameSpace;

        }

      }

    }

    return $url;

  }
}

if (!function_exists('db_listen')) {
  function db_listen($liste = false)
  {

    if ($liste) {
      \DB::listen(function ($query){
        s_log(' - x -  ');
        $content = "\n ->>>>>>> ";
        $content .= "\nquery - time: (";
        $content .= $query->time;
        $content .= ")\n";
        $content .= $query->sql;
        $content .= "\n ->>>>>>> valores  ";
        $content .= "\n";
        $content .= json_encode($query->bindings);
        Illuminate\Support\Facades\Log::info($content);
      });
    }

  }
}

if (!function_exists('get_image_type_of_base64')) {
  function get_image_type_of_base64($string)
  {

    $exploded = explode(',', $string, 2); // limit to 2 parts, i.e: find the first comma

    $extecao = str_replace("data:", "", str_replace(";base64", "", $exploded[0]));
    $extecao = str_replace("image/", "", $extecao);

    return $extecao;
  }
}

if (!function_exists('get_versao')) {
  function get_versao()
  {
    return "v. 3.5.0.72 (1.17)";
  }
}

if (!function_exists('get_proxy')) {
  function get_proxy()
  {
    return App\Http\Controllers\Controller::PROXY;
  }
}


if (!function_exists('mimify_html')) {
  function mimify_html($html)
  {
    $replace = array(
        '/<!--[^\[](.*?)[^\]]-->/s' => '',
        "/<\?php/"                  => '<?php ',
        "/\n([\S])/"                => '$1',
        "/\r/"                      => '',
        "/\n/"                      => '',
        "/\t/"                      => '',
        "/ +/"                      => ' ',
    );

    return preg_replace(array_keys($replace), array_values($replace) , $html );

  }
}


if (!function_exists('campo_class')) {
  function campo_class($campo,$classDefault = "",$key,$keyCampo = null,$item = null)
  {

    if (isset($campo['classes'])) {
      $classes = $campo['classes'];

      $retorno = (is_string($classes)) ? $classes : "" ;

    } else {

      $retorno = $classDefault;

    }

    if (isset($item['classes']) && isset($item["classes"][$keyCampo])) {
        $retorno .= " " . $item["classes"][$keyCampo];
    }

    if (isset($campo["width"])) {
      $retorno = "$retorno width-" . $campo["width"];
    }

    if (isset($campo["text"])) {
      $retorno = "$retorno " . $campo["text"];
    }

    if (isset($campo["borded"])) {

      if ($campo["borded"] == "coluna" && $key !== null ) {

        switch ($key) {

          case 0:
            $retorno = "$retorno";
            break;

          default:
            $retorno = "$retorno celula_border_left";
            break;
        }

      }


    }

    return $retorno;

  }
}



if (!function_exists('z_class')) {
  function z_class($zebrar = null,&$zebrarVar,&$zebrarDuplo = null)
  {

    // if (!isset($zebrar)) {
    //   $zebrar = null;
    //   $zebrarVar = null;
    // } else if ($zebrar) {
    //   $zebrarVar = true;
    // } else {
    //   $zebrarVar = null;
    // }

    if ($zebrar === null || $zebrar === false) {
      return false;
    }

    if ($zebrarDuplo === null) {

      $retorno = $zebrarVar;
      $zebrarVar = !$zebrarVar;

      if ($zebrar) {
        return ($retorno) ? "background-gray" : "" ;
      }

    } else {

      $retorno = $zebrarVar;

      if ($zebrarDuplo) {
        $zebrarDuplo = !$zebrarDuplo;
        $zebrarVar = !$zebrarVar;
      } else {
        $zebrarDuplo = !$zebrarDuplo;
      }

      if ($zebrar) {
        return ($retorno) ? "background-gray" : "" ;
      }

    }
  }
}

if (!function_exists('campo_value')) {
  function campo_value($campo,$key,$valor)
  {

    if (isset($campo["formato_function"])) {

      return $campo["formato_function"]($valor[$key]);

    } else if (isset($valor[$key])) {

      if (is_string($valor[$key]) || is_numeric($valor[$key])) {
        return $valor[$key];
      }

      return "?????";
    } else {

      return null;

    }
  }
}

if (!function_exists('h_campo_class')) {
  function h_campo_class($campo,$default, $key = null)
  {
    $retorno = "";

    if (isset($campo["classes_titulo"])) {
      $retorno = $campo["classes_titulo"];
    }

    if (isset($campo["width"])) {
      $retorno = "$retorno width-" . $campo["width"];
    }

    if (isset($campo["text"])) {
      $retorno = "$retorno " . $campo["text"];
    }

    if (isset($campo["borded"]) || isset($campo["h_borded"]) ) {

      $borded = isset($campo["h_borded"]) ? $campo["h_borded"] : $campo["borded"];

      if ($borded == "coluna" && $key !== null ) {

        switch ($key) {

          case 0:
            $retorno = "$retorno";
            break;

          default:
            $retorno = "$retorno celula_border_left";
            break;
        }

      }

      if ($borded == "caixa" && $key !== null ) {

        $retorno = "$retorno right-border left-border";

      }


    }

    return $retorno;
  }
}


if (!function_exists('s_usage')) {
  function s_usage()
  {

    $retorno =  [
      "memory_get_usage" => format_memory(memory_get_usage()),
      "memory_get_peak_usage" => format_memory(memory_get_peak_usage())
    ];

    if (!stristr(PHP_OS, "win")) {
      $retorno["sys_getloadavg"] = json_encode(sys_getloadavg());
    }

    return $retorno;

    // $this->line( "memory_get_usage: "
    // . format_memory(memory_get_usage())
    // . " / "
    // . format_memory(memory_get_usage(true)));

    // $this->line("memory_get_peak_usage: " . format_memory(memory_get_peak_usage()) );

    // if (!stristr(PHP_OS, "win")) {
    //     $this->line("sys_getloadavg " . json_encode(sys_getloadavg()) );
    // }

  }
}


if (!function_exists('format_money_relatorio')) {
  function format_money_relatorio($valor)
  {

    $valor = (float) $valor;

    if ($valor >= 0) {
      return format_money($valor,"");
    } else {
      return "(" . format_money($valor * -1,"") . ")";
    }

  }
}


if (!function_exists('pad_start')) {
  function pad_start($codigo,$length = 6,$str = "0",$align = STR_PAD_LEFT)
  {
    return str_pad($codigo, $length, $str, $align);
  }
}


if (!function_exists('float_clean')) {
  function float_clean($valor)
  {
    return (float) str_replace(",", ".", (string) $valor);
  }
}

if (!function_exists('format_pesquisa_float')) {
  function format_pesquisa_float()
  {
    return function ($valor) {

      if (strpos($valor, "/") !== false || strpos($valor, "-") !== false) {
        return null;
      }

      return (float) str_replace(",", ".", (string) $valor);
    };
  }
}

if (!function_exists('format_pesquisa_codigo')) {
  function format_pesquisa_codigo()
  {
    return function($string) {
      return (int) preg_replace("/[\(|\)]/", "", $string);
    };
  }
}

if (!function_exists('format_pesquisa_codigo_conta')) {
  function format_pesquisa_codigo_conta()
  {
    return function($string) {
      return mascara("#.#.#.##",str_replace(".", "", $string));
    };
  }
}

if (!function_exists('format_pesquisa_documento')) {
  function format_pesquisa_documento()
  {
    return function($string) {
      return preg_replace("/[.|\-|\/]/", "", $string);
    };
  }
}

if (!function_exists('format_pesquisa_status')) {
  function format_pesquisa_status($true,$false)
  {
    return function($valor) use ($true,$false) {
      if (strpos($true,strtolower($valor)) !== false) {
        return true;
      } else if (strpos($false,strtolower($valor)) !== false) {
        return false;
      }
      return null;
    };
  }
}


if (!function_exists('format_pesquisa_data')) {
  function format_pesquisa_data()
  {
    return function($valor) {
        $valor = str_replace("/", "-", $valor);

        if (strpos($valor, ":") !== false) {
          return null;
        }

        if (strtotime($valor)) {
          return date('Y-m-d',strtotime($valor));
        } else {
          return null;
        }
      };
  }
}

if (!function_exists('format_pesquisa_datatime')) {
  function format_pesquisa_datatime()
  {
    return function($valor) {
        $valor = str_replace("/", "-", $valor);

        if (strtotime($valor)) {
          return date("Y-m-d",strtotime($valor));
        } else {
          return null;
        }
      };
  }
}

if (!function_exists('format_pesquisa_referencia')) {
  function format_pesquisa_referencia()
  {
    return function($valor) {
      if ( substr_count($valor, "/") > 1) {
        $resultado = explode("/", $valor);
        $l = count($resultado);

        return parse_ref($resultado[$l - 2] . "/" . $resultado[$l - 1]);
      } else if ( substr_count($valor, "/") == 1 ) {
        return parse_ref($valor);
      } else {
        return 0;
      }
    };
  }
}


if (!function_exists('format_numero_por_extenso')) {
  function format_numero_por_extenso($v)
  {
    $v = filter_var($v, FILTER_SANITIZE_NUMBER_INT);
    $sin = array("centavo", "real", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
    $plu = array("centavos", "reais", "mil", "milhões", "bilhões", "trilhões","quatrilhões");
    $c = array("", "cem", "duzentos", "trezentos", "quatrocentos","quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos");
    $d = array("", "dez", "vinte", "trinta", "quarenta", "cinquenta","sessenta", "setenta", "oitenta", "noventa");
    $d10 = array("dez", "onze", "doze", "treze", "quatorze", "quinze","dezesseis", "dezesete", "dezoito", "dezenove");
    $u = array("", "um", "dois", "três", "quatro", "cinco", "seis","sete", "oito", "nove");
    $z = 0;
    $v = number_format( $v, 2, ".", "." );
    $int = explode( ".", $v );
    for ( $i = 0; $i < count( $int ); $i++ )
    {
    for ( $ii = mb_strlen( $int[$i] ); $ii < 3; $ii++ )
    {
    $int[$i] = "0" . $int[$i];
    }
    }
    $rt = null;
    $fim = count( $int ) - ($int[count( $int ) - 1] > 0 ? 1 : 2);
    for ( $i = 0; $i < count( $int ); $i++ )
    {
    $v = $int[$i];
    $rc = (($v > 100) && ($v < 200)) ? "cento" : $c[$v[0]];
    $rd = ($v[1] < 2) ? "" : $d[$v[1]];
    $ru = ($v > 0) ? (($v[1] == 1) ? $d10[$v[2]] : $u[$v[2]]) : "";
    $r = $rc . (($rc && ($rd || $ru)) ? " e " : "") . $rd . (($rd && $ru) ? " e " : "") . $ru;
    $t = count( $int ) - 1 - $i;
    $r .= $r ? " " . ($v > 1 ? $plu[$t] : $sin[$t]) : "";
    if ( $v == "000")
    $z++;
    elseif ( $z > 0 )
    $z--;
    if ( ($t == 1) && ($z > 0) && ($int[0] > 0) )
    $r .= ( ($z > 1) ? " de " : "") . $plu[$t];
    if ( $r )
    $rt = $rt . ((($i > 0) && ($i <= $fim) && ($int[0] > 0) && ($z < 1)) ? ( ($i < $fim) ? ", " : " e ") : " ") . $r;
    }
    $rt = mb_substr( $rt, 1 );
    return($rt ? trim( $rt ) : "zero");
  }
}


if (!function_exists('str_rand')) {
  function str_rand(int $min = null,int $max = null){
    $retorno = "";

    if ($max && $min && $max < $min) {
      $max = null;
      $min = null;
    }

    $valido = false;

    do {

      // vai gerando string e concatenando até o tamanho maximo
      $randDateFormat = str_shuffle("dsySdMmsuY");


      $addString = str_shuffle(md5(date($randDateFormat).str_shuffle(date($randDateFormat))));

      $retorno .= $addString;

      if (!$min && !$max) {
        $valido = true;
      } else {
        if ($max && strlen($retorno) > $max) { // verifica se esta maior que o maximo

          // corta a string até o tamanho maximo
          $retorno = substr($retorno,0,$max);
          $valido = true;
        } else if (strlen($retorno) < $min) { // verifica se esta menor que o minimo
          $valido = false;
        } else {
          $valido = true;
        }
      }

    } while (!$valido);

    return $retorno;
  }
}

if (!function_exists('get_ip_client')) {
  function get_ip_client() {
    $ip = null;

    if (!empty($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }

    return $ip;

  }
}

if (!function_exists('get_e_info')) {
  function get_e_info(\Exception $e) {
    return (object) Array(
      "original_code" => $e->getMessage(),
      "exeptionType" => get_class($e),
      "file" => $e->getFile(),
      "line" => $e->getLine(),
      // "stringTrace" => $e->getTraceAsString()
    );
  }
}

if (!function_exists('DB_ENCRYPT_M_1')) {
  function DB_ENCRYPT_M_1(String $value) {
    // criptografia $IV.$TAG.$TextoCifrado
    // $tagLength = 16;
    // $IVlength = 12;
    $metodo = 'AES-256-GCM';
    $secret = env("DB_KEY",null);
    $IV = random_bytes(openssl_cipher_iv_length($metodo));
    $tag = null;

    $TextoCifrado = openssl_encrypt($value, $metodo, $secret, OPENSSL_RAW_DATA, $IV, $tag);

    $resultadoCriptografira = base64_encode($IV.$tag.$TextoCifrado);

    // realiza embaralhamento
    $resultadoCriptografira = SysEncrypt($resultadoCriptografira);

    return $resultadoCriptografira;

  }
}

if (!function_exists('DB_DECRYPT_M_1')) {
  function DB_DECRYPT_M_1(String $value) {
    // criptografia $IV.$TAG.$TextoCifrado

    $metodo = 'AES-256-GCM';
    $secret = env("DB_KEY",null);
    $tagLength = 16;
    $IVlength = 12;

    // reodena na posição original
    $decripted = base64_decode(SysDecrypt($value));

    $IV = substr($decripted, 0,$IVlength);
    $tag = substr($decripted, $IVlength, $tagLength );

    $texto = substr($decripted, $IVlength + $tagLength );

    return openssl_decrypt( $texto, $metodo, $secret , OPENSSL_RAW_DATA,  $IV, $tag);
  }
}

if (!function_exists('SysEncrypt')) {
  /**
   *
   * @param string $psValor
   * @return string
   */
  function SysEncrypt(String $psValor){
     $s = $psValor;
     $t = strlen($psValor);
     $r='';
     if( $s<>'' ) {
      switch (strtoupper($s[0])):
        case 'A': $sm = 04+$t; break;
        case 'B': $sm = 12+$t; break;
        case 'C': $sm = 15+$t; break;
        case 'D': $sm = 68+$t; break;
        case 'E': $sm = 74+$t; break;
        case 'F': $sm = 20+$t; break;
        case 'G': $sm = 67+$t; break;
        case 'H': $sm = 88+$t; break;
        case 'I': $sm = 77+$t; break;
        case 'J': $sm = 51+$t; break;
        case 'L': $sm = 96+$t; break;
        case 'M': $sm = 01+$t; break;
        case 'N': $sm = 37+$t; break;
        case 'O': $sm = 38+$t; break;
        case 'P': $sm = 84+$t; break;
        case 'Q': $sm = 66+$t; break;
        case 'R': $sm = 44+$t; break;
        case 'S': $sm = 58+$t; break;
        case 'T': $sm = 21+$t; break;
        case 'U': $sm = 93+$t; break;
        case 'V': $sm = 49+$t; break;
        case 'X': $sm = 26+$t; break;
        case 'Y': $sm = 17+$t; break;
        case 'Z': $sm = 47+$t; break;
        case 'W': $sm = 33+$t; break;
        case 'K': $sm = 83+$t; break;
        case '0': $sm = 97+$t; break;
        case '1': $sm = 53+$t; break;
        case '2': $sm = 27+$t; break;
        case '3': $sm = 94+$t; break;
        case '4': $sm = 51+$t; break;
        case '5': $sm = 99+$t; break;
        case '6': $sm = 31+$t; break;
        case '7': $sm = 52+$t; break;
        case '8': $sm = 82+$t; break;
        case '9': $sm = 81+$t; break;
        default : $sm = 41+$t;
      endswitch;
        $o = 0;
        $r = '';
        for($i=0;$i<strlen($s);$i++) {
           if( $o == 30 ){
              $o = 1;
           }
           $o++;
           if( $i == 0 ){
              $d = substr((ord($s[$i])+5),0,3);
       } Else {
        switch ($o):
          case 2  : $d = substr((ord($s[$i])+($sm+04)),0,3); break;
          case 3  : $d = substr((ord($s[$i])+($sm+12)),0,3); break;
          case 4  : $d = substr((ord($s[$i])+($sm+15)),0,3); break;
          case 5  : $d = substr((ord($s[$i])+($sm+68)),0,3); break;
          case 6  : $d = substr((ord($s[$i])+($sm+74)),0,3); break;
          case 7  : $d = substr((ord($s[$i])+($sm+20)),0,3); break;
          case 8  : $d = substr((ord($s[$i])+($sm+67)),0,3); break;
          case 9  : $d = substr((ord($s[$i])+($sm+88)),0,3); break;
          case 10 : $d = substr((ord($s[$i])+($sm+77)),0,3); break;
          case 11 : $d = substr((ord($s[$i])+($sm+51)),0,3); break;
          case 12 : $d = substr((ord($s[$i])+($sm+96)),0,3); break;
          case 13 : $d = substr((ord($s[$i])+($sm+01)),0,3); break;
          case 14 : $d = substr((ord($s[$i])+($sm+37)),0,3); break;
          case 15 : $d = substr((ord($s[$i])+($sm+38)),0,3); break;
          case 16 : $d = substr((ord($s[$i])+($sm+84)),0,3); break;
          case 17 : $d = substr((ord($s[$i])+($sm+66)),0,3); break;
          case 18 : $d = substr((ord($s[$i])+($sm+44)),0,3); break;
          case 19 : $d = substr((ord($s[$i])+($sm+58)),0,3); break;
          case 20 : $d = substr((ord($s[$i])+($sm+21)),0,3); break;
          case 21 : $d = substr((ord($s[$i])+($sm+93)),0,3); break;
          case 22 : $d = substr((ord($s[$i])+($sm+49)),0,3); break;
          case 23 : $d = substr((ord($s[$i])+($sm+26)),0,3); break;
          case 24 : $d = substr((ord($s[$i])+($sm+17)),0,3); break;
          case 25 : $d = substr((ord($s[$i])+($sm+47)),0,3); break;
          case 26 : $d = substr((ord($s[$i])+($sm+33)),0,3); break;
          case 27 : $d = substr((ord($s[$i])+($sm+83)),0,3); break;
          case 28 : $d = substr((ord($s[$i])+($sm+97)),0,3); break;
          case 29 : $d = substr((ord($s[$i])+($sm+53)),0,3); break;
          case 30 : $d = substr((ord($s[$i])+($sm+27)),0,3); break;
        endswitch;
           }
           if( strlen($d) == 1 ){
              $d = '00'.$d;
           }
           if( strlen($d) == 2 ){
              $d = '0'.$d;
           }
           $r = $r . $d;
        }
     }
     return $r;
  }
}

if (!function_exists('SysDecrypt')) {
  /**
   *
   * @param string $psValor
   * @return string
   */
  function SysDecrypt(String $psValor) {
    $sm=0; $i=0; $o=0; $p=0; $t=0;
    $l='';
    $d=''; $s='';
    $psValor = trim($psValor);
    $s = $psValor;
    $t = round(strlen($psValor)/3);

      if($s!=''){
          $l = chr(intval(substr($s,0,3))-5);
      switch (strtoupper($l)):
            case 'A': $sm =04+$t; break;
            case 'B': $sm =12+$t; break;
            case 'C': $sm =15+$t; break;
            case 'D': $sm =68+$t; break;
            case 'E': $sm =74+$t; break;
            case 'F': $sm =20+$t; break;
            case 'G': $sm =67+$t; break;
            case 'H': $sm =88+$t; break;
            case 'I': $sm =77+$t; break;
            case 'J': $sm =51+$t; break;
            case 'L': $sm =96+$t; break;
            case 'M': $sm =01+$t; break;
            case 'N': $sm =37+$t; break;
            case 'O': $sm =38+$t; break;
            case 'P': $sm =84+$t; break;
            case 'Q': $sm =66+$t; break;
            case 'R': $sm =44+$t; break;
            case 'S': $sm =58+$t; break;
            case 'T': $sm =21+$t; break;
            case 'U': $sm =93+$t; break;
            case 'V': $sm =49+$t; break;
            case 'X': $sm =26+$t; break;
            case 'Y': $sm =17+$t; break;
            case 'Z': $sm =47+$t; break;
            case 'W': $sm =33+$t; break;
            case 'K': $sm =83+$t; break;
            case '0': $sm =97+$t; break;
            case '1': $sm =53+$t; break;
            case '2': $sm =27+$t; break;
            case '3': $sm =94+$t; break;
            case '4': $sm =51+$t; break;
            case '5': $sm =99+$t; break;
            case '6': $sm =31+$t; break;
            case '7': $sm =52+$t; break;
            case '8': $sm =82+$t; break;
            case '9': $sm =81+$t; break;
            default : $sm = 41+$t;
          endswitch;
      $o = 1;
      $i = 1;
      $p = 0;
      While (($i * 3)<strlen($s)){
        if ($o == 30){
          $o = 1;
        }
        $o++;
        $i++;
        $p += 3;
        switch ($o):
          case 2  : $d .= chr(intval(substr($s,$p,3))-$sm-04); break;
                case 3  : $d .= chr(intval(substr($s,$p,3))-$sm-12); break;
                case 4  : $d .= chr(intval(substr($s,$p,3))-$sm-15); break;
                case 5  : $d .= chr(intval(substr($s,$p,3))-$sm-68); break;
                case 6  : $d .= chr(intval(substr($s,$p,3))-$sm-74); break;
                case 7  : $d .= chr(intval(substr($s,$p,3))-$sm-20); break;
                case 8  : $d .= chr(intval(substr($s,$p,3))-$sm-67); break;
                case 9  : $d .= chr(intval(substr($s,$p,3))-$sm-88); break;
                case 10 : $d .= chr(intval(substr($s,$p,3))-$sm-77); break;
                case 11 : $d .= chr(intval(substr($s,$p,3))-$sm-51); break;
                case 12 : $d .= chr(intval(substr($s,$p,3))-$sm-96); break;
                case 13 : $d .= chr(intval(substr($s,$p,3))-$sm-01); break;
                case 14 : $d .= chr(intval(substr($s,$p,3))-$sm-37); break;
                case 15 : $d .= chr(intval(substr($s,$p,3))-$sm-38); break;
                case 16 : $d .= chr(intval(substr($s,$p,3))-$sm-84); break;
                case 17 : $d .= chr(intval(substr($s,$p,3))-$sm-66); break;
                case 18 : $d .= chr(intval(substr($s,$p,3))-$sm-44); break;
                case 19 : $d .= chr(intval(substr($s,$p,3))-$sm-58); break;
                case 20 : $d .= chr(intval(substr($s,$p,3))-$sm-21); break;
                case 21 : $d .= chr(intval(substr($s,$p,3))-$sm-93); break;
                case 22 : $d .= chr(intval(substr($s,$p,3))-$sm-49); break;
                case 23 : $d .= chr(intval(substr($s,$p,3))-$sm-26); break;
                case 24 : $d .= chr(intval(substr($s,$p,3))-$sm-17); break;
                case 25 : $d .= chr(intval(substr($s,$p,3))-$sm-47); break;
                case 26 : $d .= chr(intval(substr($s,$p,3))-$sm-33); break;
                case 27 : $d .= chr(intval(substr($s,$p,3))-$sm-83); break;
                case 28 : $d .= chr(intval(substr($s,$p,3))-$sm-97); break;
                case 29 : $d .= chr(intval(substr($s,$p,3))-$sm-53); break;
                case 30 : $d .= chr(intval(substr($s,$p,3))-$sm-27); break;
        endswitch;
      }
      return ($l.$d);
    } else {
      return '';
    }
  }
}

if (!function_exists('remove_acento')) {
  function remove_acento($string) {
    return preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç)/","/(Ç)/"),explode(" ","a A e E i I o O u U n N c C"),$string);
  }
}

if (!function_exists('remove_pontuacao')) {
  function remove_pontuacao($string) {
    $tmpString = $string;
    $parametros = array("-","*","/","+","=","_",")","(","&","¨","%","$","#","@","!","'",'"',":",";","?","{","}","[","]","´","`",".",",",">","<","|","¹","²","³","£","¢","¬","ª","º","\\");
    $tmpString = str_replace($parametros,"",$tmpString);

    return $tmpString;
  }
}

if (!function_exists('acento_strtoupper')) {
  function acento_strtoupper($string) {

    $tmpString = $string;
    $tmpString = str_replace("á","Á",$tmpString);
    $tmpString = str_replace("ä","Ä",$tmpString);
    $tmpString = str_replace("â","Â",$tmpString);
    $tmpString = str_replace("ã","Ã",$tmpString);
    $tmpString = str_replace("à","À",$tmpString);
    $tmpString = str_replace("á","Á",$tmpString);

    $tmpString = str_replace("ë","Ë",$tmpString);
    $tmpString = str_replace("ê","Ê",$tmpString);
    $tmpString = str_replace("è","È",$tmpString);
    $tmpString = str_replace("é","É",$tmpString);

    $tmpString = str_replace("ï","Ï",$tmpString);
    $tmpString = str_replace("î","Î",$tmpString);
    $tmpString = str_replace("ì","Ì",$tmpString);
    $tmpString = str_replace("í","Í",$tmpString);

    $tmpString = str_replace("ö","Ö",$tmpString);
    $tmpString = str_replace("ô","Ô",$tmpString);
    $tmpString = str_replace("õ","Õ",$tmpString);
    $tmpString = str_replace("ò","Ò",$tmpString);
    $tmpString = str_replace("ó","Ó",$tmpString);

    $tmpString = str_replace("ü","Ü",$tmpString);
    $tmpString = str_replace("û","Û",$tmpString);
    $tmpString = str_replace("ù","Ù",$tmpString);
    $tmpString = str_replace("ú","Ú",$tmpString);

    $tmpString = str_replace("ç","Ç",$tmpString);
    $tmpString = str_replace("ñ","Ñ",$tmpString);

    return $tmpString;
  }
}

if (!function_exists('slen')) {
  function slen($string) {
    return mb_strlen((string) $string,"UTF-8");
  }
}


if (!function_exists('limit_num')) {
  function limit_num($value,$size,$char = "0") {
    return str_pad(substr((string) (int) $value, 0,$size), $size, $char,STR_PAD_LEFT);
  }
}

if (!function_exists('limit_alfa')) {
  function limit_alfa($value,$size,$char = " ") {
    return str_pad(substr( remove_acento( $value ) , 0,$size), $size, " ");
  }
}

if (!function_exists('per_v')) {
  function per_v($value,$porcentagem) {
    return (float) $value * ( $porcentagem / 100 ) ;
  }
}

if (!function_exists('mail_object_to_dev')) {
  function mail_object_to_dev($object)
  {
      try {

          /* valida se deve enviar email */

          if (env_dev()) {
            return 0;
          }

          /* fim valida se deve enviar email */

          $mailToReport = config("app.mail_report");

          if (!$mailToReport) {
              $mailToReport = env("MAIL_FOR_REPORT");

              if (!$mailToReport) {
                  throw new \Exception("backEnd.erro.noMailToReport", 500);
              }

          }

          if (!is_object($object) && !is_array($object)) {
              throw new \Exception("backEnd.erro.invalidReportObject", 500);
          }

          $stringObject = json_encode($object);

          if (!$stringObject) {
              throw new \Exception("backEnd.erro.invalidReportObject", 500);
          }

          $length = mb_strlen($stringObject);

          $letter = new App\Mail\ExeptionReporterMail(
              array(
                  "exeption" => $stringObject,
                  "exeption_object" => $object,
                  "length" => $length,
              )
          );

          Illuminate\Support\Facades\Mail::to($mailToReport)->send($letter);

      } catch (\Exception $e) {
        try {
          Illuminate\Support\Facades\Log::channel("mail_fail")->emergency('NÃO FOI POSSIVEL ENVIAR EMAIL AO DESENVOLVEDOR !');
          Illuminate\Support\Facades\Log::channel("mail_fail")->emergency(format_to_string(get_e_info($e)));

        } catch (\Exception $e2) {
          Illuminate\Support\Facades\Log::channel("mail_fail")->emergency('TAMBEM NÃO FOI POSSIVEL RELATAR O ERRO !');
        }
      }
  }

}
if (!function_exists("format_money")) {
  function format_money($value,$cifrao = "R$",$decimais = 2){

    $adicional = ($value < 0) ? "-" : "";
    $arrayResult = null;
    $bigMask = "###.###.###.###.###.###.###.###.###.###.###.###.###.###,##";

    if ($decimais > 2) {
      $addBigMask = "";
      for ($i=0; $i < ($decimais - 2); $i++) {
        $addBigMask = $addBigMask . "#";
      }
      $bigMask = $bigMask . $addBigMask;
    }

    if($value < 0){
      $value = (string) abs($value);
    }

    $value = number_format((float)$value, $decimais, '.', '');

    if (is_string($value)) {

      if (strpos($value, '.') !== false) {

        $arrayResult = explode(".", $value);

        if (isset($arrayResult[1]) && strlen($arrayResult[1]) != $decimais) {
          $arrayResult[1] = str_pad(substr($arrayResult[1], 0,$decimais) , $decimais ,'0');
        }

      }else if (strpos($value, ',') !== false) {

        $arrayResult = explode(",", $value);
        if (isset($arrayResult[1]) && strlen($arrayResult[1]) != $decimais) {

          $arrayResult[1] = str_pad(substr($arrayResult[1], 0,$decimais) , $decimais ,'0');

        }

      } else {

        $arrayResult = [];
        $arrayResult[] = $value;
        $arrayResult[] = "00";

      }

    } else {
      return format_money((string) round($value,$decimais),$cifrao,$decimais);
    }


    $exessoes = [
      '4' => 1,
      '8' => 1,
      '12' => 1,
      '16' => 1,
    ];

    $valorLength = strlen($arrayResult[0]);

    $valorLength += round($valorLength / 3) ? ( round($valorLength / 3) - 1 ) : 0;

    foreach ($exessoes as $val => $mod) {
      if ((int) $valorLength == (int) $val) {
        $valorLength += $mod;
      }
    }

    $retorno = "";

    if ($cifrao) {
      $retorno = $cifrao ." ";
    }

    $retorno = $adicional . mascara(substr($bigMask, ($valorLength + $decimais + 1 ) * -1 ),$arrayResult[0].$arrayResult[1]);

    return $retorno;
  }
}

if (!function_exists('format_float')) {
  function format_float($value) {
    $valor = $value;
    if(str_contains($value,"R$ ")){
      $valor = str_replace(".","",explode("R$ ",$value)[1]);
    }

    return (int) $valor;
  }
}

function array_not_unique($raw_array) {
    $dupes = array();
    natcasesort($raw_array);
    reset ($raw_array);

    $old_key    = NULL;
    $old_value    = NULL;
    foreach ($raw_array as $key => $value) {
        if ($value === NULL) { continue; }
        if ($old_value == $value) {
            $dupes[$old_key]    = $old_value;
            $dupes[$key]        = $value;
        }
        $old_value    = $value;
        $old_key    = $key;
    }
return array_unique($dupes);
}