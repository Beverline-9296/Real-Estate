<?php

namespace App\Exceptions;

use Exception;

class PropertyException extends Exception
{
    public function render($request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'error' => $this->getMessage()
            ], $this->getCode() ?: 422);
        }

        return back()->with('error', $this->getMessage());
    }
} 