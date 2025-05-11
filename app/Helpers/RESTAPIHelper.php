<?php
namespace App\Helpers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use stdClass;

class RESTAPIHelper
{

	private static $pagination;

	public static function response($output, $status = true, $message = '', $format = 'json', $status_code = 200)
	{
	    $isSuccess = (bool) $status;

	    $response = [
	        'status'  => $isSuccess,
	        'message' => $isSuccess ? $message : (is_array($output) ? implode("\n", $output) : $output),
	    ];

	    if (!$isSuccess) {
	        $response['error_code'] = $message;
	        // Ensure message is the actual error details if output is array
	        $response['message']    = is_array($output) ? implode("\n", $output) : $output;
	        $response['body']       = (object) [];
	    } else {
	        if (!empty($output)) {
	            $response['body'] = is_array($output) || is_object($output) ? $output : (string) $output;
	        } else {
	            $response['body'] = (object) [];
	        }
	    }

	    return response()->json(
	        $response,
	        $status_code,
	        ['Content-Type' => 'application/json; charset=utf-8'],
	        JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE
	    );
	}


	public static function setPagination(LengthAwarePaginator $paginator)
	{
		self::$pagination                = new stdClass();
		self::$pagination->total_records = (int)$paginator->total();
		self::$pagination->current_page  = (int)$paginator->currentPage();
		self::$pagination->total_pages   = (int)$paginator->lastPage();
		self::$pagination->limit         = (int)$paginator->perPage();

		return new static;
	}

	public static function messageResponse($message, $status=true, $dev_message='', $format='json')
  {
		$response = [
			'status' => $status ? true : false
		];

		if ( !$status ) {
			$response['error_code'] = $dev_message;
		}

		$response['message'] = $message;

		return response()->json( $response );
	}

	public static function emptyResponse($status=true, $dev_message='', $format='json')
  	{
		$response = [
			'status' => $status ? true : false
		];

		if ( !$status ) {
			$response['error_code'] = $dev_message;
		}

		return response()->json( $response );
	}

}