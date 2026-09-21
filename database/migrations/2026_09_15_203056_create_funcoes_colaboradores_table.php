
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('funcoes_colaboradores', function (Blueprint $table) {
            $table->bigIncrements('id_funcao');
            $table->string('descricao', 255);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->unique('descricao');
        });

        Schema::table('colaboradores', function (Blueprint $table) {
            $table->unsignedBigInteger('id_funcao')->nullable();

            $table->foreign('id_funcao', 'colaboradores_id_funcao_foreign')
                ->references('id_funcao')
                ->on('funcoes_colaboradores')
                ->nullOnDelete();
        });

        $funcoes = [
            'GERENTE UNIDADE PL',
            'ENFERMEIRO PL',
            'AGENTE COMUNITARIO SAUDE',
            'AUX SAUDE BUCAL PL',
            'AUXILIAR TECNICO ADMINISTRATIVO',
            'AUX ENFERMAGEM PL',
            'ASSISTENTE SOCIAL PL',
            'TEC ENFERMAGEM PL',
            'ENCARREGADO ADM III',
            'ANALISTA SISTEMA II',
            'ENFERMEIRO SUPERVISOR PL',
            'ENFERMEIRO SUPERVISOR',
            'SUPERVISOR TEC REGIONAL PL',
            'TEC FARMACIA PL',
            'SUPERV INFORM SAUDE',
            'EDUCADOR FISICO PL',
            'MEDICO PSF',
            'PSICOLOGO PL',
            'ASSISTENTE ADMINISTRATIVO',
            'ENFERMEIRO APS',
            'COORDENADOR INFRAESTRUTURA',
            'MEDICO GINECOLOGISTA',
            'ANALISTA DE SUPORTE',
            'GERENTE UNIDADE SR',
            'MEDICO SUPERVISOR PSF RT',
            'SUPERV TEC SAUDE PL',
            'MED PL PEDIATRA',
            'FARMACEUTICO RT',
            'AUX ENFERMAGEM',
            'SUP ENGENHARIA MANUTENCAO I',
            'SUPERV MULTIPROF PL',
            'MED PL PED UPA',
            'ANALISTA ADM IV',
            'COORDENADOR GERAL',
            'TEC SAUDE BUCAL PL',
            'SUPERVISOR INFORMACAO II',
            'MEDICO PSF SUPERVISOR',
            'MEDICO NEUROLOGISTA',
            'MED ANGIOLOGISTA',
            'MED ENDOCRINOLOGISTA',
            'MEDICO ORTOPEDISTA',
            'MED UROLOGISTA',
            'ANALISTA RH PL',
            'DENTISTA RT',
            'MEDICO CARDIOLOGISTA',
            'TECNICO GESSO PL',
            'ENFERMEIRO ESPECIALIZADA',
            'SUPERV LOGISTICA III',
            'MED HOMEOPATA',
            'GER QUALIDADE',
            'FISIOTERAPEUTA PL',
            'SUP TEC SAUDE MENTAL',
            'DENTISTA PL',
            'ASSES PLANO IMPLANT',
            'MED PL CL UPA',
            'MEDICO RT SUPERVISOR',
            'TECNICO DE ENFERMAGEM',
            'ANALISTA DE BI II',
            'FISIOTERAPEUTA REABILITACAO PL',
            'FONOAUDIOLOGO PL',
            'FARMACEUTICO PL',
            'GERENTE TEC REGIONAL II',
            'GERENTE TECNICO',
            'MED PL CLINICO',
            'MEDICO OTORRINO',
            'ENFERMEIRO URG EMERG',
            'MOTORISTA SENIOR',
            'ENFERMEIRO',
            'AGENTE PROMOCAO AMBIENTAL',
            'ENC GESTAO IV',
            'MED DERMATOLOGISTA',
            'NUTRICIONISTA PL',
            'AUX SERV GERAIS PL',
            'TEC ELETROENCEFALOGRAMA PL',
            'MED GASTRO',
            'ENCAR ADMINISTRATIVO',
            'ORIENTADOR PUBLICO',
            'ASSESSOR ADMINISTRAT',
            'COORD INTELIG DADOS',
            'ENCARREGADO ADM II',
            'ZELADOR SR',
            'PSICOLOGO CLINICO',
            'MED OFTALMOLOGISTA',
            'MED GINECO PNAR',
            'MED PL HOP CLINICO',
            'MED PNEUMOLOGISTA',
            'ENFERMEIRO ESTOMOTERAPEUTA',
            'GERENTE UNIDADE JR',
            'ACOMPANHANTE IDOSO',
            'GERENTE OUVIDORIA',
            'MED PL HOSP PEDIATRA',
            'SUP TEC FARMACIA PL',
            'MED ACUPUNTURISTA',
            'TERAP OCUPACIONAL PL',
            'ASSISTENTE SOCIAL',
            'ENGENHEIRO SUP',
            'MED REUMATOLOGISTA',
            'OFICINEIRO',
            'ACOMP DE PES COM DEF',
            'MEDICO PSIQUIATRA',
            'MED CIRURGIA GERAL',
            'ZELADOR PL',
            'MED NEFROLOGISTA',
            'GERENTE MEDICO',
            'COORDENADOR DE TI',
            'DENTISTA ESP',
            'TECNICO EDUCACIONAL',
            'MOTORISTA PLENO',
            'MED PL CLIN UPA NOT',
            'MED PL PED UPA NOT',
            'AGENTE REDUCAO DANOS',
            'SUPERV QUALIDADE',
            'COORD ACOLHIM INST',
            'SUPERV TEC SAUDE BUCAL',
            'MED PL CL NOTURNO',
            'MED GINECO MASTO',
            'TEC ENFERM TRABALHO',
            'MEDICO PLANTONISTA',
            'GESTOR AMBIENTAL',
            'SUPERVISOR MANUTENCAO',
            'TEC SEG TRABALHO',
            'DENTISTA ESP CIRURGI',
            'FISIOTERAPEUTA SR',
            'ESPECIALISTA REC E SEL SR',
            'NUTRICIONISTA',
            'COORD TREIN DESENV',
            'ELETRICISTA DE MANUTENCAO',
            'MED CIRURG VASCULAR',
            'OFICIAL MANUTENCAO',
            'ENCARREGADO DE OBRA',
            'PINTOR',
            'MEDICO CLINICO GERAL',
            'MEDICO PEDIATRA',
            'NEUROPSICOLOGO',
            'ANALISTA ADM',
            'SUPERVISOR TEC REGIONAL JR',
            'SUPERVISOR SANITARISTA JR',
            'FARMACEUTICO',
            'AGENTE DE ACAO SOCIAL',
            'TEC SEG TRABALHO PL',
            'AJUDANTE GERAL',
            'MEDICO CIRURGIAO',
            'TEC SAUDE BUCAL',
            'SANITARISTA',
            'ZELADOR',
            'DENTISTA',
            'PEDREIRO',
            'MEDIC INFECTOLOGISTA',
            'MEDICO FISIATRA',
            'TEC FARMACIA JR',
            'MED PNEUMO INFANTIL',
            'MEDICO HOSPITALAR',
            'JOVEM APRENDIZ',
            'TEC.ENF. TRABALHO PL',
            'ORIENTADOR TRANSICAO DIGITAL',
            'ENGENHEIRO ANALYTICS',
            'MEDICO',
            'MED CIRUR PEDIATRICO',
            'MOTORISTA',
            'FONOAUDIOLOGO',
            'EDUCADOR FISICO',
            'AUX DE SAUDE BUCAL',
            'TEC SEG TRABALHO JR',
            'TECNICO DE GESSO',
            'ENGENHEIRO DADOS',
            'TEC FARMACIA',
            'FISIOTERAPEUTA',
            'TERAP OCUPACIONAL',
            'CIRURGIAO DENTISTA',
            'AUX DE SERV GERAIS',
            'COPEIRO',
            'SUPERV MULTIPROF',
            'MED NEURO INFANTIL',
            'BIOMEDICO',
            'MED ENDOCRINO INFANTIL',
        ];

        $agora = now();

        $registros = array_map(function ($descricao) use ($agora) {
            return [
                'descricao' => $descricao,
                'ativo' => true,
                'created_at' => $agora,
                'updated_at' => $agora,
            ];
        }, $funcoes);

        DB::table('funcoes_colaboradores')->insert($registros);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colaboradores', function (Blueprint $table) {
            $table->dropForeign('colaboradores_id_funcao_foreign');
            $table->dropColumn('id_funcao');
        });

        Schema::dropIfExists('funcoes_colaboradores');
    }
};

