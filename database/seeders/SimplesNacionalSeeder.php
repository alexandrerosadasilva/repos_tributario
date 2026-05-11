<?php

namespace Database\Seeders;

use App\Models\SimplesNacionalAnexo;
use App\Models\SimplesNacionalFaixa;
use App\Models\SimplesNacionalReparticao;
use Illuminate\Database\Seeder;

class SimplesNacionalSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAnexoIII();
        $this->seedAnexoIV();
        $this->seedAnexoV();
    }

    private function seedAnexoIII()
    {
        $anexo = SimplesNacionalAnexo::firstOrCreate(
            ['numero' => 'III'],
            [
                'descricao'    => 'Locação de bens móveis e serviços não relacionados',
                'observacoes'  => 'Alíquotas e partilha - Lei Complementar 214/2015',
                'ativo'        => true,
            ]
        );

        $faixas = [
            ['numero' => 1, 'minima' => 0, 'maxima' => 180000, 'aliquota' => 6.00, 'deducao' => 0],
            ['numero' => 2, 'minima' => 180000.01, 'maxima' => 360000, 'aliquota' => 11.20, 'deducao' => 9360],
            ['numero' => 3, 'minima' => 360000.01, 'maxima' => 720000, 'aliquota' => 13.50, 'deducao' => 17640],
            ['numero' => 4, 'minima' => 720000.01, 'maxima' => 1800000, 'aliquota' => 16.00, 'deducao' => 35640],
            ['numero' => 5, 'minima' => 1800000.01, 'maxima' => 3600000, 'aliquota' => 21.00, 'deducao' => 125640],
            ['numero' => 6, 'minima' => 3600000.01, 'maxima' => 4800000, 'aliquota' => 33.00, 'deducao' => 648000],
        ];

        $reparticoes = [
            1 => ['IRPJ' => 4.00, 'CSLL' => 3.50, 'Cofins' => 12.82, 'PIS' => 2.78, 'CPP' => 43.40, 'ISS' => 33.50],
            2 => ['IRPJ' => 4.00, 'CSLL' => 3.50, 'Cofins' => 14.05, 'PIS' => 3.05, 'CPP' => 43.40, 'ISS' => 32.00],
            3 => ['IRPJ' => 4.00, 'CSLL' => 3.50, 'Cofins' => 13.64, 'PIS' => 2.96, 'CPP' => 43.40, 'ISS' => 32.50],
            4 => ['IRPJ' => 4.00, 'CSLL' => 3.50, 'Cofins' => 13.64, 'PIS' => 2.96, 'CPP' => 43.40, 'ISS' => 32.50],
            5 => ['IRPJ' => 4.00, 'CSLL' => 3.50, 'Cofins' => 12.82, 'PIS' => 2.78, 'CPP' => 43.40, 'ISS' => 33.50],
            6 => ['IRPJ' => 35.00, 'CSLL' => 15.00, 'Cofins' => 16.03, 'PIS' => 3.47, 'CPP' => 30.50],
        ];

        foreach ($faixas as $fData) {
            $faixa = SimplesNacionalFaixa::updateOrCreate(
                ['anexo_id' => $anexo->id, 'numero_faixa' => $fData['numero']],
                [
                    'receita_minima'  => $fData['minima'],
                    'receita_maxima'  => $fData['maxima'],
                    'aliquota'        => $fData['aliquota'],
                    'valor_deducao'   => $fData['deducao'],
                ]
            );

            foreach ($reparticoes[$fData['numero']] ?? [] as $tributo => $percentual) {
                SimplesNacionalReparticao::updateOrCreate(
                    ['faixa_id' => $faixa->id, 'tributo' => $tributo],
                    ['percentual' => $percentual]
                );
            }
        }
    }

    private function seedAnexoIV()
    {
        $anexo = SimplesNacionalAnexo::firstOrCreate(
            ['numero' => 'IV'],
            [
                'descricao'    => 'Prestação de serviços relacionados § 5º-C',
                'observacoes'  => 'Alíquotas e partilha - Lei Complementar 214/2015',
                'ativo'        => true,
            ]
        );

        $faixas = [
            ['numero' => 1, 'minima' => 0, 'maxima' => 180000, 'aliquota' => 4.50, 'deducao' => 0],
            ['numero' => 2, 'minima' => 180000.01, 'maxima' => 360000, 'aliquota' => 9.00, 'deducao' => 8100],
            ['numero' => 3, 'minima' => 360000.01, 'maxima' => 720000, 'aliquota' => 10.20, 'deducao' => 12420],
            ['numero' => 4, 'minima' => 720000.01, 'maxima' => 1800000, 'aliquota' => 14.00, 'deducao' => 39780],
            ['numero' => 5, 'minima' => 1800000.01, 'maxima' => 3600000, 'aliquota' => 22.00, 'deducao' => 183780],
            ['numero' => 6, 'minima' => 3600000.01, 'maxima' => 4800000, 'aliquota' => 33.00, 'deducao' => 828000],
        ];

        $reparticoes = [
            1 => ['IRPJ' => 18.80, 'CSLL' => 15.20, 'Cofins' => 17.67, 'PIS' => 3.83, 'ISS' => 44.50],
            2 => ['IRPJ' => 19.80, 'CSLL' => 15.20, 'Cofins' => 20.55, 'PIS' => 4.45, 'ISS' => 40.00],
            3 => ['IRPJ' => 20.80, 'CSLL' => 15.20, 'Cofins' => 19.73, 'PIS' => 4.27, 'ISS' => 40.00],
            4 => ['IRPJ' => 17.80, 'CSLL' => 19.20, 'Cofins' => 18.90, 'PIS' => 4.10, 'ISS' => 40.00],
            5 => ['IRPJ' => 18.80, 'CSLL' => 19.20, 'Cofins' => 18.08, 'PIS' => 3.92, 'ISS' => 40.00],
            6 => ['IRPJ' => 53.50, 'CSLL' => 21.50, 'Cofins' => 20.55, 'PIS' => 4.45],
        ];

        foreach ($faixas as $fData) {
            $faixa = SimplesNacionalFaixa::updateOrCreate(
                ['anexo_id' => $anexo->id, 'numero_faixa' => $fData['numero']],
                [
                    'receita_minima'  => $fData['minima'],
                    'receita_maxima'  => $fData['maxima'],
                    'aliquota'        => $fData['aliquota'],
                    'valor_deducao'   => $fData['deducao'],
                ]
            );

            foreach ($reparticoes[$fData['numero']] ?? [] as $tributo => $percentual) {
                SimplesNacionalReparticao::updateOrCreate(
                    ['faixa_id' => $faixa->id, 'tributo' => $tributo],
                    ['percentual' => $percentual]
                );
            }
        }
    }

    private function seedAnexoV()
    {
        $anexo = SimplesNacionalAnexo::firstOrCreate(
            ['numero' => 'V'],
            [
                'descricao'    => 'Prestação de serviços relacionados § 5º-I',
                'observacoes'  => 'Alíquotas e partilha - Lei Complementar 214/2015',
                'ativo'        => true,
            ]
        );

        $faixas = [
            ['numero' => 1, 'minima' => 0, 'maxima' => 180000, 'aliquota' => 15.50, 'deducao' => 0],
            ['numero' => 2, 'minima' => 180000.01, 'maxima' => 360000, 'aliquota' => 18.00, 'deducao' => 4500],
            ['numero' => 3, 'minima' => 360000.01, 'maxima' => 720000, 'aliquota' => 19.50, 'deducao' => 9900],
            ['numero' => 4, 'minima' => 720000.01, 'maxima' => 1800000, 'aliquota' => 20.50, 'deducao' => 17100],
            ['numero' => 5, 'minima' => 1800000.01, 'maxima' => 3600000, 'aliquota' => 23.00, 'deducao' => 62100],
            ['numero' => 6, 'minima' => 3600000.01, 'maxima' => 4800000, 'aliquota' => 30.50, 'deducao' => 540000],
        ];

        $reparticoes = [
            1 => ['IRPJ' => 25.00, 'CSLL' => 15.00, 'Cofins' => 14.10, 'PIS' => 3.05, 'CPP' => 28.85, 'ISS' => 14.00],
            2 => ['IRPJ' => 23.00, 'CSLL' => 15.00, 'Cofins' => 14.10, 'PIS' => 3.05, 'CPP' => 27.85, 'ISS' => 17.00],
            3 => ['IRPJ' => 24.00, 'CSLL' => 15.00, 'Cofins' => 14.92, 'PIS' => 3.23, 'CPP' => 23.85, 'ISS' => 19.00],
            4 => ['IRPJ' => 21.00, 'CSLL' => 15.00, 'Cofins' => 15.74, 'PIS' => 3.41, 'CPP' => 23.85, 'ISS' => 21.00],
            5 => ['IRPJ' => 23.00, 'CSLL' => 12.50, 'Cofins' => 14.10, 'PIS' => 3.05, 'CPP' => 23.85, 'ISS' => 23.50],
            6 => ['IRPJ' => 35.00, 'CSLL' => 15.50, 'Cofins' => 16.44, 'PIS' => 3.56, 'CPP' => 29.50],
        ];

        foreach ($faixas as $fData) {
            $faixa = SimplesNacionalFaixa::updateOrCreate(
                ['anexo_id' => $anexo->id, 'numero_faixa' => $fData['numero']],
                [
                    'receita_minima'  => $fData['minima'],
                    'receita_maxima'  => $fData['maxima'],
                    'aliquota'        => $fData['aliquota'],
                    'valor_deducao'   => $fData['deducao'],
                ]
            );

            foreach ($reparticoes[$fData['numero']] ?? [] as $tributo => $percentual) {
                SimplesNacionalReparticao::updateOrCreate(
                    ['faixa_id' => $faixa->id, 'tributo' => $tributo],
                    ['percentual' => $percentual]
                );
            }
        }
    }
}
