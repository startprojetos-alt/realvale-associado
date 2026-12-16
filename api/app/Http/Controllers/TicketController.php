<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Services\GeradorBoletoService;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Ticket;

class TicketController extends Controller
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
      
    public function listar(Request $request){
      try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Ticket::class);
          $parametros = $this->getParametros($request);

          $user = $request->user();

          $query = Ticket::selectRaw(getCampos(Ticket::class,true));
          $query->where("associate_id",$user->id);
          $query->orderBy('due_date','desc');

          $retorno = $query->get();
          if ($include) {
            $retorno->load($include);
          }

          return $this->getJsonApiResponse($retorno,$includeSimple);
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

    public function visualizar(Request $request, $id){
      try {
  
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request);
        $user = $request->user();
  
        $Ticket = Ticket::findOrFail( (int) $id);
        
        if ($Ticket->associate_id != $user->id) {
          throw new Exception("backEnd.erro.ticket.notAutorize");
        }

        if ($include) {
          $Ticket->load($include);
        }
  
        return $this->getJsonApiResponse($Ticket,$include);
  
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("visualizarAssembleia"));
      }
    }

    public function visualizarBoleto(Request $request,$id) {
      try {
        $parametros = $this->getParametros($request);
        $user = $request->user();
  
        $ticket = Ticket::findOrFail((int) $id);
  
        if ($ticket->associate_id != $user->id) {
          throw new Exception("backEnd.erro.ticket.notAutorize");
        }

        $servicoBoleto = new GeradorBoletoService();
  
        $servicoBoleto->addBoleto($ticket);
  
        // if ($boleto->layout) {
        //   $servicoBoleto->setLayout($boleto->layout);
        // }
  
        $retorno = (object) [
          'data' => $servicoBoleto->render()
        ];
  
        return json_encode($retorno);
  
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("preVisualizarBoleto"));
      }
    }
}
