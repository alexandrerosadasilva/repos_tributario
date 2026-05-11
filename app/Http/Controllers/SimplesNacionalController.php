<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\ClienteSimpleNacional;
use App\Models\SimplesNacionalAnexo;
use App\Models\SimplesNacionalAuditoria;
use App\Models\SimplesNacionalSimulacao;
use Illuminate\Http\Request;

class SimplesNacionalController extends Controller
{
    public function index()
    {
        $anexos = SimplesNacionalAnexo::with('faixas', 'clientes')->get();
        return view('simples_nacional.index', compact('anexos'));
    }

    public function show(SimplesNacionalAnexo $simplesnacional)
    {
        $simplesnacional->load('faixas.reparticoes', 'clientes.cliente');
        return view('simples_nacional.show', ['anexo' => $simplesnacional]);
    }

    public function clienteRegime(Cliente $cliente)
    {
        $cliente->load('simplesNacional.anexo.faixas.reparticoes');
        $anexos = SimplesNacionalAnexo::ativos()->get();

        return view('simples_nacional.cliente_regime', compact('cliente', 'anexos'));
    }

    public function salvarClienteRegime(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'anexo_id'      => 'required|exists:simples_nacional_anexos,id',
            'receita_anual' => 'required|numeric|min:0',
        ], [
            'anexo_id.required'      => 'Selecione um anexo/regime.',
            'receita_anual.required' => 'Informe a receita anual esperada.',
        ]);

        $regime = $cliente->simplesNacional;
        if ($regime) {
            $regime->update(['ativo' => false]);
        }

        $novoRegime = ClienteSimpleNacional::create([
            'cliente_id'    => $cliente->id,
            'anexo_id'      => $validated['anexo_id'],
            'receita_anual' => $validated['receita_anual'],
            'ativo'         => true,
        ]);

        $this->registrarAuditoria(
            'cliente_simples_nacional',
            $novoRegime->id,
            'create',
            null,
            $validated,
            'Regime tributário vinculado ao cliente ' . $cliente->nome
        );

        return redirect()->route('clientes.show', $cliente)
            ->with('sucesso', 'Regime tributário vinculado com sucesso!');
    }

    public function calculadora(Cliente $cliente)
    {
        $regime = $cliente->simplesNacional;

        if (!$regime) {
            return redirect()->route('simples-nacional.cliente-regime', $cliente)
                ->with('erro', 'Cliente não possui regime tributário vinculado.');
        }

        $regime->load('anexo.faixas.reparticoes');
        $impostos = $regime->calcularImpostos();

        // Carrega a última simulação do cliente
        $ultimaSimulacao = SimplesNacionalSimulacao::doCliente($cliente->id)
            ->latest('created_at')
            ->first();

        return view('simples_nacional.calculadora', compact('cliente', 'regime', 'impostos', 'ultimaSimulacao'));
    }

    public function simulador(Request $request, Cliente $cliente)
    {
        $request->validate([
            'receita' => 'required|numeric|min:0',
            'anexo_id' => 'required|exists:simples_nacional_anexos,id',
        ]);

        $anexo = SimplesNacionalAnexo::find($request->anexo_id);
        $anexo->load('faixas.reparticoes');

        $receita = $request->receita;
        $faixa = $anexo->faixas
            ->where('receita_minima', '<=', $receita)
            ->where(function ($q) use ($receita) {
                return $q->whereNull('receita_maxima')->orWhere('receita_maxima', '>=', $receita);
            })
            ->first();

        if (!$faixa) {
            return back()->with('erro', 'Receita fora das faixas deste regime.');
        }

        $impostoTotal = ($receita * $faixa->aliquota / 100) - $faixa->valor_deducao;

        $resultado = [
            'receita'           => $receita,
            'faixa'             => $faixa->numero_faixa,
            'aliquota'          => $faixa->aliquota,
            'imposto_total'     => max(0, $impostoTotal),
            'valor_deducao'     => $faixa->valor_deducao,
            'tipo'              => 'simulacao',
            'tributos'          => [],
        ];

        foreach ($faixa->reparticoes as $rep) {
            $valor = ($impostoTotal * $rep->percentual / 100);
            $resultado['tributos'][$rep->tributo] = [
                'percentual' => $rep->percentual,
                'valor'      => max(0, $valor),
                'descricao'  => $rep->getNomeTributo(),
            ];
        }

        // Salva a simulação no banco de dados
        SimplesNacionalSimulacao::create([
            'cliente_id' => $cliente->id,
            'anexo_id' => $anexo->id,
            'receita_simulada' => $receita,
            'aliquota_utilizada' => $faixa->aliquota,
            'imposto_total' => $resultado['imposto_total'],
            'valor_deducao' => $faixa->valor_deducao,
            'reparticoes' => $resultado['tributos'],
            'tipo' => 'simulacao',
            'usuario_id' => auth()->id(),
            'ip' => request()->ip(),
        ]);

        return back()->with('resultado', $resultado);
    }

    public function simuladorCustomizado(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'receita_custom' => 'required|numeric|min:0',
            'aliquota_custom' => 'required|numeric|min:0|max:100',
            'anexo_id' => 'required|exists:simples_nacional_anexos,id',
        ]);

        $anexo = SimplesNacionalAnexo::find($validated['anexo_id']);
        $anexo->load('faixas.reparticoes');

        $receita = $validated['receita_custom'];
        $aliquotaCustomizada = $validated['aliquota_custom'];

        $faixa = $anexo->faixas
            ->where('receita_minima', '<=', $receita)
            ->where(function ($q) use ($receita) {
                return $q->whereNull('receita_maxima')->orWhere('receita_maxima', '>=', $receita);
            })
            ->first();

        if (!$faixa) {
            return back()->with('erro', 'Receita fora das faixas deste regime.');
        }

        $impostoTotal = ($receita * $aliquotaCustomizada / 100) - $faixa->valor_deducao;

        $resultado = [
            'receita'           => $receita,
            'faixa'             => $faixa->numero_faixa,
            'aliquota'          => $aliquotaCustomizada,
            'aliquota_original' => $faixa->aliquota,
            'imposto_total'     => max(0, $impostoTotal),
            'valor_deducao'     => $faixa->valor_deducao,
            'tipo'              => 'customizado',
            'tributos'          => [],
        ];

        foreach ($faixa->reparticoes as $rep) {
            $valor = ($impostoTotal * $rep->percentual / 100);
            $resultado['tributos'][$rep->tributo] = [
                'percentual' => $rep->percentual,
                'valor'      => max(0, $valor),
                'descricao'  => $rep->getNomeTributo(),
            ];
        }

        // Salva a simulação customizada no banco de dados
        SimplesNacionalSimulacao::create([
            'cliente_id' => $cliente->id,
            'anexo_id' => $anexo->id,
            'receita_simulada' => $receita,
            'aliquota_utilizada' => $aliquotaCustomizada,
            'imposto_total' => $resultado['imposto_total'],
            'valor_deducao' => $faixa->valor_deducao,
            'reparticoes' => $resultado['tributos'],
            'tipo' => 'customizada',
            'usuario_id' => auth()->id(),
            'ip' => request()->ip(),
        ]);

        return back()->with('resultado', $resultado);
    }

    public function historico(Cliente $cliente)
    {
        $clienteRegimeIds = ClienteSimpleNacional::where('cliente_id', $cliente->id)
                                                 ->pluck('id')
                                                 ->toArray();

        $auditorias = SimplesNacionalAuditoria::whereIn('registro_id', $clienteRegimeIds)
                                             ->where('tabela', 'cliente_simples_nacional')
                                             ->orderBy('data_alteracao', 'desc')
                                             ->paginate(15);

        return view('simples_nacional.historico', compact('cliente', 'auditorias'));
    }

    private function registrarAuditoria($tabela, $registro_id, $acao, $dados_antigos, $dados_novos, $descricao = null)
    {
        SimplesNacionalAuditoria::create([
            'tabela'             => $tabela,
            'registro_id'        => $registro_id,
            'acao'               => $acao,
            'usuario_id'         => auth()->id(),
            'dados_antigos'      => $dados_antigos ? json_encode($dados_antigos) : null,
            'dados_novos'        => json_encode($dados_novos),
            'ip'                 => request()->ip(),
            'descricao'          => $descricao,
        ]);
    }
}
