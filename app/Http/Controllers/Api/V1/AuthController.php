<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;

use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use App\Helpers\RESTAPIHelper;
use Illuminate\Support\Str;
use Validator;
use Mail;

use Throwable;
/**
 * @OA\SecurityScheme(
 *     type="apiKey",
 *     scheme="bearer",
 *     name= "Authorization",
 *     in= "header",
 *     securityScheme="bearerAuth"
 * )
 */

class AuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // $this->middleware('signed')->only('sendResetLink', 'resetingPassword');
        // $this->middleware('throttle:6,1')->only('sendResetLink', 'resetingPassword');
    }
    
    /**
     * @OA\Post(
     *     path="/api/v1/login",
     *     operationId="Login",
     *     tags={"Authentication"},
     *     summary="Login",
     *     description="Login here",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email", "password", "device_type", "device_token"},
     *                 @OA\Property(property="email", type="string", format="email"),
     *                 @OA\Property(property="password", type="string", format="password"),
     *                 @OA\Property(
     *                     property="device_type",
     *                     type="string",
     *                     enum={"ios", "android"}
     *                 ),
     *                 @OA\Property(property="device_token", type="string", format="text"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Register Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Register Successfully",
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
    //login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
            'device_type'  => 'nullable|in:ios,android',
            'device_token' => 'required'
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }
        $user = User::where('email', $request->email)->first();

        if (empty($user)) {
            return RESTAPIHelper::response('No account foud.', false, 'login_exception');
        } elseif(isset($user) && $user->is_active != 1) {
            return RESTAPIHelper::response('Your account is inactive.', false, 'login_exception');
        } 

        if (!$user || !Hash::check($request->password, $user->password)) {
            return RESTAPIHelper::response('The provided credentials are incorrect.', false, 'login_exception');
        }
        
        // if ($user && !$user->email_verified_at) {
        //     return RESTAPIHelper::response('Please verify your email.', false, 'login_exception');
        // }

        DB::beginTransaction();

        try {
            $user->tokens()->delete();
            $user->update([
                'device_type'   =>  $request->device_type??'',
                'device_token'  =>  $request->device_token??''
            ]);
            $token = $user->createToken( $user->name . $request->device_name . rand(0,99))->plainTextToken;
            
            // $userArr   =   [
            //     "id" => $user->id??"",
            //     "name" => $user->name??"",
            //     "first_name" => $user->first_name??"",
            //     "last_name" => $user->last_name??"",
            //     "email" => $user->email??"",
            //     "phone" => $user->phone??"",
            //     "image" => $user->image??"",
            //     "address" => $user->address??"",
            //     "stripe_id" =>  $user->stripe_id,
            //     "status" =>  $user->status??"",
            //     "role" =>  $user->role??"",
            //     "device_type" =>  $user->device_type??"",
            //     "device_token" =>  $user->device_token??"",
            //     "latitude" =>  $user->latitude??"",
            //     "longitude" =>  $user->longitude??"",
            // ];


        
            $data   =   [
                'id'                    =>  $user->id,
                'api_token'             =>  $token,
                'user'                  =>  $user,
            ];
            
            // HelperFunctions::logUserActivity($user->id, 'Login' ,$user->full_name . " has logged in via " . $request->device_type);
            DB::commit();            
            return RESTAPIHelper::response($data, true, 'Login Success!');
        } catch (\Exception $e) {
            DB::rollback();
            info($e->getMessage());
            // HelperFunctions::logUserActivity($user->id, 'Login Failed' ,$user->full_name . " failed to login.");
            return RESTAPIHelper::response('Something went wrong', false, 'error_exception');
        }
    }

    //logout
    /**
        * @OA\Post(
        *     path="/api/v1/logout",
        *     operationId="logout",
        *     tags={"Authentication"},
        *     summary="Logout",
        *     description="Logout here",
        *     security={{ "bearerAuth": {} }},
        *     @OA\Response(
        *         response=201,
        *         description="Register Successfully",
        *         @OA\JsonContent()
        *     ),
        *     @OA\Response(
        *         response=200,
        *         description="Register Successfully",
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
    public function logout(Request $request)
    {
        auth()->user()->update(['device_token'=>'']);
        auth()->user()->tokens()->delete();
        return RESTAPIHelper::response("", true, "Logged out!");
    }

 
}
