<?php

namespace App\Traits\Response;

use Illuminate\Http\JsonResponse;

trait jsonResponseTrait
{
    private function _privateResponse($response, $success_message = null, $redirectUrl = null): JsonResponse {
        if($response['status'] == 'error') {
            return jsonResponse(
                'error',
                ''
            );
        }
        if ($response['status'] == 'info') {
            return jsonResponse(
                'info',
                ''
            );
        }

        return jsonResponse(
            'success',
            $success_message,
            $redirectUrl ?? url()->previous()
        ); 
    }
}
