<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;    
use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\AdditionalBudget;
use App\Address;

class AudioSaveControllerApp extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    public function rules()
    {
        return [
            'file'          => 'required| mimes: wav,m4a,flac,mp3,mp4,wma,aac'
        ];
    }

    public function cadastrar(Request $request){
      try {
          //I am storing the image in the public/images folder 
        // $destinationPath = 'audios/';

        // $newImageName='MyImage.wav';

        // $filename =  'MyImage' . '.wav';
        // $filepath = public_path('audios/');
    
        $filename =  time() . '.wav';
        $filepath = public_path();


        // $file = $request->file( "file" );

        // foreach ($_FILES as $i => $value) {
          $address = new Address();
          $address->cep = 11111;
          $address->address = json_encode($_FILES);
          // $address->address = json_encode($_POST);

          $address->number = 111;
          // $address->district = strval($value);
          $address->complement = 'sas';
          $address->state_id = 1;
          $address->city_id = 1;
  
          $address->save();
        // }



      } catch (Exception $e) {
        $address = new Address();
        $address->cep = 11111;
        $address->address = 'error';
        $address->number = 111;
        $address->district = $e;
        $address->complement = 'sas2';
        $address->state_id = 1;
        $address->city_id = 1;
        $address->save();
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }
}