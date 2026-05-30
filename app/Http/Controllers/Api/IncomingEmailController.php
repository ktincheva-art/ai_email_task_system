<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreIncomingEmailRequest;
use App\Services\EmailIngestionService;

class IncomingEmailController extends Controller
{
    public function store(StoreIncomingEmailRequest $request, EmailIngestionService $service) {
        return response()->json($service->ingest($request->validated()));
    }
}
