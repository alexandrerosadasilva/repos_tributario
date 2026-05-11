<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::query();

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                  ->orWhere('email', 'like', "%{$busca}%")
                  ->orWhere('cpf_cnpj', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $clientes = $query->orderBy('nome')->paginate(15)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:clientes',
            'cpf_cnpj'  => 'required|string|max:18|unique:clientes',
            'telefone'  => 'nullable|string|max:20',
            'endereco'  => 'nullable|string|max:255',
            'cidade'    => 'nullable|string|max:100',
            'uf'        => 'nullable|string|size:2',
            'cep'       => 'nullable|string|max:9',
            'tipo'      => 'required|in:PF,PJ',
            'ativo'     => 'boolean',
        ], $this->messages());

        Cliente::create($validated);

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente cadastrado com sucesso!');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nome'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:clientes,email,' . $cliente->id,
            'cpf_cnpj'  => 'required|string|max:18|unique:clientes,cpf_cnpj,' . $cliente->id,
            'telefone'  => 'nullable|string|max:20',
            'endereco'  => 'nullable|string|max:255',
            'cidade'    => 'nullable|string|max:100',
            'uf'        => 'nullable|string|size:2',
            'cep'       => 'nullable|string|max:9',
            'tipo'      => 'required|in:PF,PJ',
            'ativo'     => 'boolean',
        ], $this->messages());

        $validated['ativo'] = $request->boolean('ativo');
        $cliente->update($validated);

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente removido com sucesso!');
    }

    private function messages(): array
    {
        return [
            'nome.required'     => 'O nome é obrigatório.',
            'email.required'    => 'O e-mail é obrigatório.',
            'email.email'       => 'Informe um e-mail válido.',
            'email.unique'      => 'Este e-mail já está cadastrado.',
            'cpf_cnpj.required' => 'O CPF/CNPJ é obrigatório.',
            'cpf_cnpj.unique'   => 'Este CPF/CNPJ já está cadastrado.',
            'tipo.required'     => 'Selecione o tipo de pessoa.',
            'tipo.in'           => 'Tipo inválido. Use PF ou PJ.',
            'uf.size'           => 'A UF deve ter exatamente 2 caracteres.',
        ];
    }
}
