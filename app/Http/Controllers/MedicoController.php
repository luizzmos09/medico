<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function store(Request $request)
    {
        $medico = Medico::create([

            'nome_completo' => $request->nome_completo,
            'especialidade' => $request->especialidade,
            'crm' => $request->crm,
            'data_nascimento' => $request->data_nascimento,
            'cpf' => $request->cpf,
            'mail' => $request->mail,
            'telefone' => $request->telefone,
            'hora_inicio_fim' => $request->hora_inicio_fim
        ]);

        return response()->json($medico);
    }

    public function index()
    {
        $medicos = Medico::all();
        return response()->json($medicos);
    }

    public function show($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['medico não encontrado']);
        }

        return response()->json($medico);
    }
}
