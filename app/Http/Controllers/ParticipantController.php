<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveParticipantRequest;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $queryText = $request->query('q');
        $search = is_string($queryText) ? mb_substr(trim($queryText), 0, 100) : '';
        $query = Participant::query()->orderBy('numero_rifa');

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                foreach (preg_split('/\s+/u', $search, flags: PREG_SPLIT_NO_EMPTY) as $term) {
                    $query->where(function (Builder $query) use ($term): void {
                        $pattern = '%'.strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                        $query->whereRaw("LOWER(nombre) LIKE ? ESCAPE '!'", [mb_strtolower($pattern)])
                            ->orWhereRaw("LOWER(apellido) LIKE ? ESCAPE '!'", [mb_strtolower($pattern)]);

                        if (ctype_digit($term) && (float) $term <= 4294967295) {
                            $query->orWhere('numero_rifa', (int) $term);
                        }
                    });
                }
            });
        }

        $participants = $query->simplePaginate(25)->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create', ['participant' => new Participant]);
    }

    public function store(SaveParticipantRequest $request)
    {
        $request->saveParticipant();

        return redirect()->route('participants.index')
            ->with('success', 'Participante registrado correctamente.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(SaveParticipantRequest $request, Participant $participant)
    {
        $request->saveParticipant($participant);

        return redirect()->route('participants.index')
            ->with('success', 'Participante actualizado correctamente.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participante eliminado y número liberado.');
    }

    public function receipt(Participant $participant)
    {
        return view('participants.receipt', compact('participant'));
    }
}
