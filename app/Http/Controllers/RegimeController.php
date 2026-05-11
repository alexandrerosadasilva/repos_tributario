<?php

namespace App\Http\Controllers;

use App\Models\Regime;
use Illuminate\Http\Request;

class RegimeController extends Controller
{
    public function index(Request $request)
    {
        $query = Regime::query();

        if ($request->filled('busca')) {
            $query->where('descricao', 'like', "%{$request->busca}%");
        }

        if ($request->filled('ativo')) {
            $query->where('Ativo', $request->ativo);
        }

        $regimes = $query->orderBy('descricao')->paginate(15)->withQueryString();

        return view('regimes.index', compact('regimes'));
    }

    public function create()
    {
        return view('regimes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255|unique:regimes',
            'Ativo'     => 'boolean',
        ], $this->messages());

        $validated['Ativo'] = $request->boolean('Ativo');
        $validated['data_create'] = now();

        Regime::create($validated);

        return redirect()->route('regimes.index')
            ->with('sucesso', 'Regime tributário cadastrado com sucesso!');
    }

    public function show(Regime $regime)
    {
        return view('regimes.show', compact('regime'));
    }

    public function edit(Regime $regime)
    {
        return view('regimes.edit', compact('regime'));
    }

    public function update(Request $request, Regime $regime)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255|unique:regimes,descricao,' . $regime->Id_Regime . ',Id_Regime',
            'Ativo'     => 'boolean',
        ], $this->messages());

        $validated['Ativo'] = $request->boolean('Ativo');

        $regime->update($validated);

        return redirect()->route('regimes.index')
            ->with('sucesso', 'Regime tributário atualizado com sucesso!');
    }

    public function destroy(Regime $regime)
    {
        $regime->delete();

        return redirect()->route('regimes.index')
            ->with('sucesso', 'Regime tributário removido com sucesso!');
    }

    private function messages(): array
    {
        return [
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.unique'   => 'Este regime já está cadastrado.',
        ];
    }
}
