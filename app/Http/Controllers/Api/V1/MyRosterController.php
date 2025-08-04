<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\RESTAPIHelper;
use App\Http\Controllers\Controller;
use App\Models\HRM\Service;
use Illuminate\Http\Request;

class MyRosterController extends Controller
{
    //
    /**
     * @OA\Post(
     *     path="/api/v1/my-roster/services",
     *     operationId="services",
     *     tags={"My Roster"},
     *     summary="Get All Services",
     *     description="Get All Services.",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Data Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Data Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

     public function services()
     {
         $services = Service::select('id','name','abbr','color')->orderBy('name', 'asc')->get();
         return RESTAPIHelper::response($services , true, 'Services Get successfully');
     }
}
