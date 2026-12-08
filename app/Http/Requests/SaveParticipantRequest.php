<?php

namespace App\Http\Requests;

use App\Models\Participant;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveParticipantRequest extends FormRequest
{
    public function rules(): array
    {
        $unique = Rule::unique(Participant::class, 'numero_rifa');
        $participant = $this->route('participant');

        if ($participant instanceof Participant) {
            $unique->ignore($participant);
        }

        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'nombre' => [...$presence, 'string', 'max:255'],
            'apellido' => [...$presence, 'string', 'max:255'],
            'numero_rifa' => [...$presence, 'integer', 'between:0,4294967295', $unique],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingresa el nombre.',
            'apellido.required' => 'Ingresa el apellido.',
            'numero_rifa.required' => 'Ingresa un número de rifa.',
            'numero_rifa.integer' => 'El número de rifa debe ser un entero.',
            'numero_rifa.between' => 'El número de rifa debe estar entre 0 y 4294967295.',
            'numero_rifa.unique' => 'Este número de rifa ya está reservado.',
        ];
    }

    public function saveParticipant(?Participant $participant = null): Participant
    {
        $participant ??= new Participant;

        try {
            $participant->fill($this->validated())->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'numero_rifa' => $this->messages()['numero_rifa.unique'],
            ]);
        }

        return $participant;
    }
}
