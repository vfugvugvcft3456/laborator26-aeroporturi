<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\Aeroport;

class AeroporturiController extends Controller
{
    public function index(Request $request, Response $response, array $args): Response
    {
        $aeroporturi = Aeroport::where('country', 'GB')->get();

        $html = $this->view('aeroporturi.php', ['aeroporturi' => $aeroporturi]);

        $response->getBody()->write($html);
        return $response;
    }
}