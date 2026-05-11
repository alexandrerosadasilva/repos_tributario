<?php

namespace App\Http\Controllers;

use App\Models\Cnae;
use Illuminate\Http\Request;

class CnaeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cnae::query();

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(fn($q) => $q->where('desc_cnae', 'like', "%{$busca}%")
                                      ->orWhere('numero_cnae', 'like', "%{$busca}%"));
        }

        if ($request->filled('ativo')) {
            $query->where('ativo', $request->ativo);
        }

        $cnaes = $query->orderBy('numero_cnae')->paginate(15)->withQueryString();

        return view('cnaes.index', compact('cnaes'));
    }

    public function create()
    {
        return view('cnaes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'desc_cnae'   => 'required|string|max:255',
            'numero_cnae' => 'required|string|max:50|unique:cnaes',
            'ativo'       => 'boolean',
        ], $this->messages());

        $validated['ativo'] = $request->boolean('ativo');
        $validated['data_create'] = now();

        Cnae::create($validated);

        return redirect()->route('cnaes.index')
            ->with('sucesso', 'CNAE cadastrado com sucesso!');
    }

    public function show(Cnae $cnae)
    {
        return view('cnaes.show', compact('cnae'));
    }

    public function edit(Cnae $cnae)
    {
        return view('cnaes.edit', compact('cnae'));
    }

    public function update(Request $request, Cnae $cnae)
    {
        $validated = $request->validate([
            'desc_cnae'   => 'required|string|max:255',
            'numero_cnae' => 'required|string|max:50|unique:cnaes,numero_cnae,' . $cnae->Id_Cnae . ',Id_Cnae',
            'ativo'       => 'boolean',
        ], $this->messages());

        $validated['ativo'] = $request->boolean('ativo');

        $cnae->update($validated);

        return redirect()->route('cnaes.index')
            ->with('sucesso', 'CNAE atualizado com sucesso!');
    }

    public function destroy(Cnae $cnae)
    {
        $cnae->delete();

        return redirect()->route('cnaes.index')
            ->with('sucesso', 'CNAE removido com sucesso!');
    }

    private function messages(): array
    {
        return [
            'desc_cnae.required'   => 'A descrição é obrigatória.',
            'numero_cnae.required' => 'O número do CNAE é obrigatório.',
            'numero_cnae.unique'   => 'Este número de CNAE já está cadastrado.',
        ];
    }
}
