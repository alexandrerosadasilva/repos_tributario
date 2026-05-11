<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DreCliente;
use Illuminate\Http\Request;

class DreClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = DreCliente::with('cliente');

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->whereHas('cliente', fn($q) => $q->where('nome', 'like', "%{$busca}%")
                                                     ->orWhere('cpf_cnpj', 'like', "%{$busca}%"));
        }

        $dreClientes = $query->orderBy('Id_Dre', 'desc')->paginate(15)->withQueryString();

        return view('dre_clientes.index', compact('dreClientes'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('dre_clientes.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_cliente' => 'required|integer|exists:clientes,id',
        ], [
            'id_cliente.required' => 'Selecione um cliente.',
            'id_cliente.exists'   => 'Cliente não encontrado.',
        ]);

        DreCliente::create($validated);

        return redirect()->route('dre-clientes.index')
            ->with('sucesso', 'Registro DRE criado com sucesso!');
    }

    public function show(DreCliente $dreCliente)
    {
        $dreCliente->load('cliente');
        return view('dre_clientes.show', compact('dreCliente'));
    }

    public function edit(DreCliente $dreCliente)
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('dre_clientes.edit', compact('dreCliente', 'clientes'));
    }

    public function update(Request $request, DreCliente $dreCliente)
    {
        $validated = $request->validate([
            'id_cliente' => 'required|integer|exists:clientes,id',
        ], [
            'id_cliente.required' => 'Selecione um cliente.',
            'id_cliente.exists'   => 'Cliente não encontrado.',
        ]);

        $dreCliente->update($validated);

        return redirect()->route('dre-clientes.index')
            ->with('sucesso', 'Registro DRE atualizado com sucesso!');
    }

    public function destroy(DreCliente $dreCliente)
    {
        $dreCliente->delete();

        return redirect()->route('dre-clientes.index')
            ->with('sucesso', 'Registro DRE removido com sucesso!');
    }
}
