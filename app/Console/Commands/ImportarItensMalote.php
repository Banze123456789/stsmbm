<?php

namespace App\Console\Commands;

use App\Models\Malote\MaloteCategoriaItem;
use App\Models\Malote\MaloteTipoItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportarItensMalote extends Command
{
    protected $signature = 'malote:importar-itens';
    protected $description = 'Importa a relação inicial de categorias e itens do SISLAB sem duplicar registros.';

    public function handle(): int
    {
        $registros = $this->registros();
        $incluidos = 0;
        $existentes = 0;

        DB::transaction(function () use ($registros, &$incluidos, &$existentes) {
            foreach ($registros as $registro) {
                $categoria = MaloteCategoriaItem::firstOrCreate(
                    ['nome' => $registro['categoria']],
                    ['ativo' => true]
                );

                $item = MaloteTipoItem::firstOrCreate(
                    [
                        'categoria_id' => $categoria->id,
                        'descricao' => $registro['descricao'],
                        'tipo' => $registro['tipo'],
                    ],
                    [
                        'observacao' => $registro['observacao'],
                        'ativo' => true,
                    ]
                );

                if ($item->wasRecentlyCreated) {
                    $incluidos++;
                } else {
                    $existentes++;
                }
            }
        });

        $this->info("Importação concluída. Novos itens: {$incluidos}. Já existentes: {$existentes}.");
        return self::SUCCESS;
    }

    private function registros(): array
    {
        $dados = [
            ['Campanhas', 'Campanha LACRE SOLIDÁRIO - Garrafa PET 2l com lacres', 'Malote', 'CAMPANHA 2026 - INICIO OFICIAL 22JUN2026. Limite máximo de 2 garrafas pet de 2lt por malote (dentro da bolsa). SEMPRE INFORMAR NA DESCRIÇÃO A QUANTIDADE QUE ESTÁ SENDO ENVIADA.'],
            ['Campanhas', 'Campanha LACRE SOLIDÁRIO - Garrafa PET 2l com lacres', 'Protocolo', 'CAMPANHA 2026 - INICIO OFICIAL 22JUN2026. Quando a quantidade ultrapassar duas garrafas pet de 2lt, a entrega deverá ser realizada diretamente no CTA/Entreposto, por meios próprios da unidade, mediante aviso prévio à Jessica Proença.'],
            ['Documentos', 'Fatura/Conta de Consumo (Sabesp e Enel)', 'Malote', 'Enviar a via original.'],
            ['Recursos Humanos', 'Prontuário Colaborador Ativo', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Prontuário de Colaborador Ativo: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Aditamento Contratual', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Aditamento Contratual: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Prontuário de Colaborador Inativo', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Prontuário de Colaborador Inativo: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Espelho de ponto', 'Malote', 'Informar iniciais do funcionário, número de matrícula e período (no sistema e físico/envelope): Espelho de Ponto: A.B.C.D Matricula 1234 - Período: xxxx a xxxx. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Advertência', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Advertência: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Aviso de férias', 'Malote', 'Informar iniciais do funcionário, número de matrícula e período (no sistema e físico/envelope): Aviso de férias: A.B.C.D Matricula 1234 - Período: xxxx a xxxx. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Vias referentes a transferência de colaborador', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Transferência de Colaborador Ativo: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Licença Maternidade', 'Malote', 'Informar iniciais do funcionário e número de matrícula (no sistema e físico/envelope): Licença Maternidade: A.B.C.D Matricula 1234. Quando houver mais de 1 (um) documento, favor "Adicionar Item" para inserção individual.'],
            ['Recursos Humanos', 'Ficha EPI', 'Malote', null],
            ['Documentos', 'CIMBPM', 'Malote', null],
            ['Documentos', 'CRP', 'Malote', null],
            ['Documentos', 'Fechamento ODP', 'Malote', null],
            ['Materiais', 'Pilhas', 'Malote', 'Limite máximo de 1kg por malote. (Acima de 1kg - alinhar com a Equipe PAVS).'],
            ['Documentos', 'Folhas para Encadernação', 'Malote', 'Mínimo de 50 folhas por caderno.'],
            ['Patrimônio', 'Documentos Patrimônio', 'Malote', null],
            ['Informática', 'Smartphones PEP (Avaliação/Manutenção do Equipamento para Substituição)', 'Malote', 'Informar número do chamado.'],
            ['Informática', 'Smartphones PEP (Substituição por garantia)', 'Malote', 'Informar número do chamado.'],
            ['Saúde', 'Movimentação Gesso - Odontológico', 'Malote', null],
            ['Recursos Humanos', 'Cartões Benefícios/Crachás e acessórios de colaborador transferido', 'Malote', 'Enviar para unidade atual de atuação.'],
            ['Saúde', 'Resultado de exames médicos', 'Malote', 'Os exames devem estar devidamente identificados com: tipo de exame, nome completo ou sigla do paciente, unidade de destino e número do protocolo. Devem ser tramitados dentro da bolsa do malote. Obs.: Ao inserir no SIS-Protocolos, deve-se "Adicionar Item" para cada resultado de exame. Ficando assim, uma linha para cada exame no mesmo número de protocolo.'],
            ['Saúde', 'Resultado de exames médicos (casos prioritários, excepcionais)', 'Malote', 'Os exames devem estar devidamente identificados com: tipo de exame, nome completo ou sigla do paciente, unidade de destino e número do protocolo. Devem ser tramitados dentro da bolsa do malote. Obs.: Ao inserir no SIS-Protocolos, deve-se "Adicionar Item" para cada resultado de exame. Ficando assim, uma linha para cada exame no mesmo número de protocolo.'],
            ['Saúde', 'Resultado de exames médicos (casos prioritários, excepcionais)', 'Protocolo', 'Informar tipo de exame, nome completo do paciente, unidade de destino, número do protocolo (entregar em mãos, ao portador CEJAM).'],
            ['Informática', 'Monitor (Entre Unidades )', 'Protocolo', null],
            ['Informática', 'HD (Entre Unidades )', 'Protocolo', null],
            ['Informática', 'CPU (Entre Unidades )', 'Protocolo', null],
            ['Informática', 'Nobreak (Entre Unidades )', 'Protocolo', null],
            ['Informática', 'Monitor (Com Defeito)', 'Protocolo', null],
            ['Informática', 'HD (Com Defeito)', 'Protocolo', null],
            ['Informática', 'CPU (Com Defeito)', 'Protocolo', null],
            ['Informática', 'Nobreak (Com Defeito)', 'Protocolo', null],
            ['Recursos Humanos', 'Uniformes para descarte, troca e/ou devolução', 'Protocolo', 'Informar o motivo do envio.'],
            ['Compras', 'Troca compras e Devolução Pedido Unidade', 'Protocolo', 'Informar o motivo do envio.'],
        ];

        return array_map(fn ($r) => [
            'categoria' => $r[0],
            'descricao' => $r[1],
            'tipo' => $r[2],
            'observacao' => $r[3],
        ], $dados);
    }
}
