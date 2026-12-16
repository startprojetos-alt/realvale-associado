<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Vehicle;
use App\Document;
use App\PriceTable;
use App\Table;
use DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class DocumentsController extends Controller
{
  /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @param Response
     */

     public function __construct(Response $response)
    {
        $this->response = $response;
    }
    
      public function getBaseDoc(Request $request){
        try {
  
          // -*- visualizar os dados iniciais para a logica
          // $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta

          $valores = [];
          $documentQuery = Document::selectRaw(getCampos(Document::class,true));

          if(isset($parametros['vehicle'])){
            $valores['vehicle_id'] = $parametros['vehicle'];
            // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
          };
          if(isset($parametros['user'])){
            $valores['user_id'] = $parametros['user'];
            // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
          };
          if(isset($parametros['event'])){
            $valores['event_id'] = $parametros['event'];
            // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
          };

          if (isset($parametros['type'])) {
            $documentQuery->where('type',$parametros['type']);
          }
          if (isset($parametros['document'])) {
            $documentQuery->where('id',$parametros['document']);
          }
  
          $document = $documentQuery->first();

          // $document = Document::where('type',$parametros['type'])->first();
          $htmlLinha = '';

          if (isset($document)) {
            $document->load(['docGroups','docGroups.group','docGroups.group.lines','lines']);
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('enable_remote', true);
            $options->set("DOMPDF_ENABLE_REMOTE", false);
            $dompdf = new Dompdf($options);

            $htmlLinha = $this->geraHtmlPdf($document,$valores);
            
            $dompdf->loadHtml($htmlLinha);
            $dompdf->setPaper('A4');
            $dompdf->render();
          }

          return $htmlLinha;
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarDesign"));
        }
  
      }
}
