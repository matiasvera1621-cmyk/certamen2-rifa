<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveParticipantRequest;
use App\Models\Participant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ApiParticipantController extends Controller
{
    public function index(): JsonResponse
    {
        $participants = Participant::orderBy('numero_rifa')->get();

        return response()->json(['data' => $participants]);
    }

    public function store(SaveParticipantRequest $request): JsonResponse
    {
        $participant = $request->saveParticipant();

        return response()->json(['data' => $participant], 201, [
            'Location' => route('api.participants.show', $participant),
        ]);
    }

    public function show(Participant $participant): JsonResponse
    {
        return response()->json(['data' => $participant]);
    }

    public function update(SaveParticipantRequest $request, Participant $participant): JsonResponse
    {
        return response()->json(['data' => $request->saveParticipant($participant)]);
    }

    public function destroy(Participant $participant): Response
    {
        $participant->delete();

        return response()->noContent();
    }
}
