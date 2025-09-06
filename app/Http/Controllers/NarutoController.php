<?php

namespace App\Http\Controllers;

use App\Models\Naruto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NarutoController extends Controller
{
    public function index()
    {
        $personagens = Naruto::all();
        $contador = $personagens->count();

        if ($contador > 0) {
            return response()->json([
                'success' => true,
                'message' => 'Personagens encontrados com sucesso!',
                'data' => $personagens,
                'total' => $contador
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Nenhum personagem encontrado.'
        ], 404);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'cla' => 'required',
            'olhos' => 'required',
            'idade' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Registros inválidos',
                'errors'  => $validator->errors()
            ], 400);
        }

        $personagem = Naruto::create($request->all());

        if ($personagem) {
            return response()->json([
                'success' => true,
                'message' => 'Personagem cadastrado com sucesso!',
                'data'    => $personagem
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erro ao cadastrar o personagem'
        ], 500);
    }

    public function show(Naruto $naruto)
    {
        return response()->json([
            'success' => true,
            'data' => $naruto
        ], 200);
    }

    public function update(Request $request, Naruto $naruto)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'cla'   => 'required',
            'olhos' => 'required',
            'idade' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Registros inválidos',
                'errors'  => $validator->errors()
            ], 400);
        }

        $naruto->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Personagem atualizado com sucesso!',
            'data' => $naruto
        ], 200);
    }

    public function destroy(Naruto $naruto)
    {
        $naruto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Personagem removido com sucesso!'
        ], 200);
    }
}
