<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventAttendee;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventAttendeeController extends Controller
{
    private const PARTICIPANT_PROFILES = [
        'EQUIPE DE STANDS / EXPOSITORES',
        'FUNCIONÁRIO GRUPO BTZ',
        'INTEGRADO (GRANJEIRO)',
        'VISITANTE / CONVIDADO',
    ];

    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q', ''));
        $from = $request->query('from'); // YYYY-MM-DD
        $to   = $request->query('to');   // YYYY-MM-DD

        $query = EventAttendee::query();

        if ($q !== '') {
            $qDigits = preg_replace('/\D+/', '', $q);

            $query->where(function ($sub) use ($q, $qDigits) {
                $sub->where('name', 'ilike', "%{$q}%")
                    ->orWhere('cpf', 'like', "%{$qDigits}%")
                    ->orWhere('phone', 'like', "%{$qDigits}%")
                    ->orWhere('city_name', 'ilike', "%{$q}%")
                    ->orWhere('state_uf', 'ilike', "%{$q}%")
                    ->orWhere('participant_profile', 'ilike', "%{$q}%");
            });
        }

        if ($from) $query->whereDate('created_at', '>=', $from);
        if ($to)   $query->whereDate('created_at', '<=', $to);

        $attendees = $query->orderByDesc('created_at')->paginate(15);

        return response()->json($attendees)->header('Connection', 'close');
    }

    public function store(Request $request)
    {
        // normaliza CPF e telefone
        $cpf   = preg_replace('/\D+/', '', (string) $request->input('cpf'));
        $phone = preg_replace('/\D+/', '', (string) $request->input('phone'));

        $request->merge([
            'cpf'   => $cpf,
            'phone' => $phone,
        ]);

        $data = $request->validate([
            'participant_profile' => ['required', 'string', Rule::in(self::PARTICIPANT_PROFILES)],
            'name'                => ['required', 'string', 'min:3', 'max:150'],

            'cpf' => [
                'required',
                'digits:11',
                Rule::unique('event_attendees', 'cpf'),
            ],

            'phone' => ['required', 'string', 'max:20'],

            'city_name'      => ['required', 'string', 'max:120'],
            'state_uf'       => ['required', 'string', 'size:2'],
            'city_ibge_code' => ['required', 'integer'],

            'responsible_tech' => ['required', 'string', 'max:120'],
        ]);

        // Padroniza em CAIXA ALTA
        $data['participant_profile'] = mb_strtoupper($data['participant_profile']);
        $data['name']               = mb_strtoupper($data['name']);
        $data['city_name']          = mb_strtoupper($data['city_name']);
        $data['state_uf']           = mb_strtoupper($data['state_uf']);
        $data['responsible_tech']   = mb_strtoupper($data['responsible_tech']);

        try {
            $attendee = EventAttendee::create($data);
        } catch (QueryException $e) {
            // Postgres unique_violation = 23505
            if (($e->errorInfo[0] ?? null) === '23505') {
                return response()
                    ->json([
                        'message' => 'CPF já cadastrado.',
                        'errors' => [
                            'cpf' => ['CPF já cadastrado.'],
                        ],
                    ], 422)
                    ->header('Connection', 'close');
            }

            throw $e;
        }

        // ✅ retorna só campos (evita serialização “estranha” e pendurar)
        return response()
            ->json([
                'message'  => 'Cadastro realizado com sucesso.',
                'attendee' => [
                    'id' => $attendee->id,
                    'participant_profile' => $attendee->participant_profile,
                    'name' => $attendee->name,
                    'cpf' => $attendee->cpf,
                    'phone' => $attendee->phone,
                    'city_name' => $attendee->city_name,
                    'state_uf' => $attendee->state_uf,
                    'city_ibge_code' => $attendee->city_ibge_code,
                    'responsible_tech' => $attendee->responsible_tech,
                    'label_printed' => (bool) $attendee->label_printed,
                    'created_at' => optional($attendee->created_at)->toISOString(),
                ],
            ], 201)
            ->header('Connection', 'close');
    }

    public function printLabel(int $id)
    {
        $attendee = EventAttendee::findOrFail($id);

        $attendee->update([
            'label_printed' => true,
        ]);

        // ✅ retorno mínimo + Connection close
        return response()
            ->json([
                'message'  => 'Etiqueta marcada como impressa.',
                'attendee' => [
                    'id' => $attendee->id,
                    'label_printed' => (bool) $attendee->label_printed,
                ],
            ])
            ->header('Connection', 'close');
    }
}
