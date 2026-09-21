<meta charset="UTF-8">

<style>
    @page {
        size: landscape;
        margin: 5mm;
    }

    table {
        border-collapse: collapse;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 8px;
        width: max-content;
        table-layout: fixed;
    }

    th, td {
        border: 1px solid #000000;
        padding: 4px 5px;
        text-align: center;
        vertical-align: middle;
        overflow: hidden;
        box-sizing: border-box;
    }

    /* ESTILOS DOS CABEÇALHOS */
    thead tr.cab1 {
        height: 55px;
        background-color: #073763;
        color: #FFFFFF;
        font-weight: bold;
        font-size: 8.5px;
    }

    thead tr.cab2 {
        height: 40px;
        background-color: #3D85C6;
        color: #FFFFFF;
        font-weight: bold;
        font-size: 8px;
    }

    thead tr.cab3 {
        height: 45px;
        background-color: #073763;
        color: #FFFFFF;
        font-weight: bold;
        font-size: 8px;
    }

    /* CORES ESPECÍFICAS */
    .bg-dark-blue { background-color: #073763; color: #FFFFFF; }
    .bg-light-blue { background-color: #3D85C6; color: #FFFFFF; }
    .bg-yellow { background-color: #FFFF00; color: #000000; }
    .bg-soft-blue { background-color: #A4C2F4; color: #990000; }
    .txt-red { color: #FF0000; }

    th {
        white-space: normal;
        word-wrap: break-word;
        line-height: 1.1;
    }

    /* ALTURA DAS LINHAS DE DADOS */
    tbody tr {
        height: 45px;
    }

    tbody td {
        white-space: nowrap;
        font-size: 9px;
    }
</style>

<table border="1">
    <thead>
        <!-- LINHA 1 DE CABEÇALHO -->
        <tr class="cab1">
            <th rowspan="3" class="bg-dark-blue" style="width: 60px;">MÊS</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 150px;">UNIDADE DE SAÚDE (informar o nome conforme o CNES)</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 45px;">CNES</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 190px;">ESPAÇO ESCOLAR (informar o nome conforme INEP)</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 90px;">TIPO DE ESPAÇO ESCOLAR (informar se é CEI, EMEI, etc)</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 80px;">INEP</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 95px;">Nº de alunos inscritos por UBS</th>
            
            <th colspan="3" class="bg-yellow">Informar o nº de eSB (por tipo) que atuam na Unidade</th>
            
            <th rowspan="3" class="bg-soft-blue" style="width: 110px;">Nº de alunos autorizados por TCLE (informar o nº de autorizações recebidas no mês, não acumulativo)</th>
            <th rowspan="3" class="bg-dark-blue" style="width: 105px;">Nº de Alunos Triados (informar o nº de alunos triados no mês, não acumulativo)</th>
            
            <th colspan="3" rowspan="2" class="bg-yellow">Nº de Grupos realizados - Ações Educativas</th>
            
            <th rowspan="3" class="bg-yellow" style="width: 90px;">Nº de PROCEDIMENTOS realizados de Escovações Supervisionadas nos espaços escolares</th>
            
            <th colspan="2">Nº de PROCEDIMENTOS realizados de Fluorterapia Intensiva nos espaços escolares</th>
            <th colspan="4" class="bg-dark-blue">Nº de PROCEDIMENTOS de MIO realizados nos espaços escolares</th>
            
            <th rowspan="3" class="bg-dark-blue" style="width: 105px;">Nº de Alunos que foram encaminhados p/ atendimento na UBS</th>
            
            <!-- CÁRIE -->
            <th colspan="8" class="bg-dark-blue">CÁRIE (Todas as faixas etárias) *OBS: para os bebês que não possuem dentes rompidos na cavidade bucal, considerar RISCO A.</th>
            
            <th colspan="3" class="bg-dark-blue txt-red">SANGRAMENTO (gengivite em 3 SÍTIOS) RESPONDER 1 ou 0 (até os 11a 11me 29d) *Deverá ser informado na linha o valor da soma dos examinados 1 ou 0 que foram avaliados.</th>
            <th colspan="3" class="bg-dark-blue txt-red">X *Deverá ser informado na linha o valor da soma dos examinados 0 ou 1 que foram avaliados.</th>
            <th colspan="8" class="bg-dark-blue">DOENÇA PERIODONTAL (situação do pior sextante) (A partir dos 12 anos)</th>
            <th colspan="5" class="bg-dark-blue">CONDIÇÃO OCLUSAL (A partir dos 4 anos até 11 anos 11 meses e 29 dias)</th>
            <th colspan="5" class="bg-dark-blue">CONDIÇÃO OCLUSAL (A partir dos 12 anos)</th>
            <th colspan="4" class="bg-dark-blue">TECIDO MOLE (Todas as faixas etárias)</th>
        </tr>

        <!-- LINHA 2 DE CABEÇALHO -->
        <tr class="cab2">
            <!-- eSB -->
            <th rowspan="2" class="bg-yellow" style="width: 50px;">CD sem auxiliar</th>
            <th rowspan="2" class="bg-yellow" style="width: 70px;">CD + 1 ASB (independente da carga horária)</th>
            <th rowspan="2" class="bg-yellow" style="width: 55px;">CD + 1 ASB + 1 TSB</th>

            <!-- Fluorterapia -->
            <th rowspan="2" class="bg-dark-blue" style="width: 150px;">Aplicação tópica de flúor com o uso de verniz fluoretado 01.01.02.007-4 - APLICAÇÃO TÓPICA DE FLÚOR (INDIVIDUAL POR SESSÃO)</th>
            <th rowspan="2" class="bg-yellow" style="width: 150px;">Aplicação tópica de flúor com o uso de flúor gel 01.01.02.001-5 - AÇÃO COLETIVA DE APLICAÇÃO TÓPICA DE FLÚOR GEL</th>

            <!-- MIO -->
            <th colspan="2" class="bg-dark-blue">ART</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 85px;">CARIOSTÁTICO (computar o nº de dentes tratados)</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 85px;">SELANTE (computar o nº de dentes tratados)</th>

            <!-- CÁRIE -->
            <th class="bg-light-blue" style="width: 45px;">Risco Baixo</th>
            <th colspan="2" class="bg-light-blue">Risco Moderado</th>
            <th colspan="4" class="bg-light-blue">Risco Alto</th>
            <th rowspan="2" class="bg-light-blue" style="width: 50px;">TOTAL</th>

            <!-- Sangramento -->
            <th rowspan="2" class="bg-dark-blue" style="width: 35px;">SIM</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 35px;">NÃO</th>
            <th rowspan="2" class="bg-light-blue" style="width: 45px;">TOTAL</th>

            <!-- Desdentado Total (Corrigido para 3 colunas) -->
            <th colspan="3" class="bg-light-blue">Desdentado Total (perda de todos os dentes permanentes)</th>

            <!-- Doença Periodontal (Corrigido colspans) -->
            <th colspan="2" class="bg-light-blue">Risco Baixo</th>
            <th colspan="3" class="bg-light-blue">Risco Moderado</th>
            <th colspan="2" class="bg-light-blue">Alto Risco</th>
            <th rowspan="2" class="bg-light-blue" style="width: 50px;">P_PERIO</th>

            <!-- Oclusal 4-11 -->
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">N</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">L</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">M</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">S</th>
            <th rowspan="2" class="bg-light-blue" style="width: 45px;">TOTAL</th>

            <!-- Oclusal >=12 -->
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">N</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">L</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">M</th>
            <th rowspan="2" class="bg-dark-blue" style="width: 30px;">S</th>
            <th rowspan="2" class="bg-light-blue" style="width: 45px;">TOTAL</th>

            <!-- Tecido Mole -->
            <th class="bg-light-blue" style="width: 55px;">Risco Baixo</th>
            <th class="bg-light-blue" style="width: 65px;">Risco Moderado</th>
            <th class="bg-light-blue" style="width: 55px;">Alto Risco</th>
            <th rowspan="2" class="bg-light-blue" style="width: 50px;">TOTAL</th>
        </tr>

        <!-- LINHA 3 DE CABEÇALHO -->
        <tr class="cab3">
            <th class="bg-yellow" style="width: 75px;">Pais/ Responsáveis</th>
            <th class="bg-yellow" style="width: 90px;">Professores/ Funcionários da Instituição Ensino</th>
            <th class="bg-yellow" style="width: 75px;">Alunos</th>

            <th class="bg-dark-blue" style="width: 80px;">Nº de alunos que receberam ART</th>
            <th class="bg-dark-blue" style="width: 80px;">Nº de dentes que receberam ART</th>

            <!-- CÁRIE -->
            <th class="bg-dark-blue" style="width: 30px;">A</th>
            <th class="bg-dark-blue" style="width: 30px;">B</th>
            <th class="bg-dark-blue" style="width: 30px;">C</th>
            <th class="bg-dark-blue" style="width: 30px;">D</th>
            <th class="bg-dark-blue" style="width: 30px;">E</th>
            <th class="bg-dark-blue" style="width: 30px;">F</th>
            <th class="bg-dark-blue txt-red" style="width: 30px;">G</th>

            <!-- Desdentado Total (NÃO, SIM, TOTAL) -->
            <th class="bg-dark-blue" style="width: 40px;">NÃO</th>
            <th class="bg-dark-blue" style="width: 40px;">SIM</th>
            <th class="bg-light-blue" style="width: 45px;">TOTAL</th>

            <!-- Doença Periodontal (0, X, 1, 2, B, 6, 8) -->
            <th class="bg-dark-blue" style="width: 30px;">0</th>
            <th class="bg-dark-blue" style="width: 30px;">X</th>
            <th class="bg-dark-blue" style="width: 30px;">1</th>
            <th class="bg-dark-blue" style="width: 30px;">2</th>
            <th class="bg-dark-blue" style="width: 30px;">B</th>
            <th class="bg-dark-blue" style="width: 30px;">6</th>
            <th class="bg-dark-blue" style="width: 30px;">8</th>

            <!-- Tecido Mole -->
            <th class="bg-dark-blue" style="width: 55px;">0</th>
            <th class="bg-dark-blue" style="width: 65px;">1</th>
            <th class="bg-dark-blue" style="width: 55px;">2</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dados as $item)
        <tr>
            <!-- Identificação -->
            <td>{{ $item['mes'] ?? '' }}</td>
            <td>{{ $item['unidade'] ?? '' }}</td>
            <td>{{ $item['cnes'] ?? '' }}</td>
            <td>{{ $item['escola'] ?? '' }}</td>
            <td>{{ $item['tipo_escola'] ?? '' }}</td>
            <td>{{ $item['inep'] ?? '' }}</td>
            <td>{{ $item['alunos_total'] ?? 0 }}</td>

            <!-- eSB -->
            <td>{{ $item['cd_sem_auxiliar'] ?? 0 }}</td>
            <td>{{ $item['cd_asb'] ?? 0 }}</td>
            <td>{{ $item['cd_asb_tsb'] ?? 0 }}</td>

            <!-- Triagem e Coletivas -->
            <td>{{ $item['tcle'] ?? 0 }}</td>
            <td>{{ $item['triagem'] ?? 0 }}</td>
            <td>{{ $item['grupo_pais'] ?? 0 }}</td>
            <td>{{ $item['grupo_professores'] ?? 0 }}</td>
            <td>{{ $item['grupo_alunos'] ?? 0 }}</td>
            <td>{{ $item['escovacao_supervisionada'] ?? 0 }}</td>

            <!-- Fluorterapia -->
            <td>{{ $item['verniz_fluor'] ?? 0 }}</td>
            <td>{{ $item['fluor_gel'] ?? 0 }}</td>

            <!-- MIO -->
            <td>{{ $item['art_alunos'] ?? 0 }}</td>
            <td>{{ $item['art_dentes'] ?? 0 }}</td>
            <td>{{ $item['cariostatico_dentes'] ?? 0 }}</td>
            <td>{{ $item['selante_dentes'] ?? 0 }}</td>

            <!-- Encaminhamento -->
            <td>{{ $item['encaminhados_ubs'] ?? 0 }}</td>

            <!-- Cárie -->
            <td>{{ $item['carie_a'] ?? 0 }}</td>
            <td>{{ $item['carie_b'] ?? 0 }}</td>
            <td>{{ $item['carie_c'] ?? 0 }}</td>
            <td>{{ $item['carie_d'] ?? 0 }}</td>
            <td>{{ $item['carie_e'] ?? 0 }}</td>
            <td>{{ $item['carie_f'] ?? 0 }}</td>
            <td>{{ $item['carie_g'] ?? 0 }}</td> 
            <td>{{ $item['carie_total'] ?? 0 }}</td>
   
            <!-- Sangramento -->
            <td>{{ $item['sangramento_sim'] ?? 0 }}</td>
            <td>{{ $item['sangramento_nao'] ?? 0 }}</td>
            <td>{{ $item['sangramento_total'] ?? 0 }}</td>

            <!-- Desdentado Total -->
            <td>{{ $item['desdentado_nao'] ?? 0 }}</td>
            <td>{{ $item['desdentado_sim'] ?? 0 }}</td>
            <td>{{ $item['desdentado_total'] ?? 0 }}</td> 

            <!-- Doença Periodontal -->
            <td>{{ $item['perio_0'] ?? 0 }}</td>
            <td>{{ $item['perio_x'] ?? 0 }}</td>
            <td>{{ $item['perio_1'] ?? 0 }}</td>
            <td>{{ $item['perio_2'] ?? 0 }}</td>
            <td>{{ $item['perio_b'] ?? 0 }}</td>
            <td>{{ $item['perio_6'] ?? 0 }}</td>
            <td>{{ $item['perio_8'] ?? 0 }}</td>
            <td>{{ $item['p_perio'] ?? 0 }}</td>

            <!-- Oclusal 4 a 11 anos -->
            <td>{{ $item['oclusal_inf_n'] ?? 0 }}</td>
            <td>{{ $item['oclusal_inf_l'] ?? 0 }}</td>
            <td>{{ $item['oclusal_inf_m'] ?? 0 }}</td>
            <td>{{ $item['oclusal_inf_s'] ?? 0 }}</td>
            <td>{{ $item['oclusal_inf_total'] ?? 0 }}</td>

            <!-- Oclusal >= 12 anos -->
            <td>{{ $item['oclusal_sup_n'] ?? 0 }}</td>
            <td>{{ $item['oclusal_sup_l'] ?? 0 }}</td>
            <td>{{ $item['oclusal_sup_m'] ?? 0 }}</td>
            <td>{{ $item['oclusal_sup_s'] ?? 0 }}</td>
            <td>{{ $item['oclusal_sup_total'] ?? 0 }}</td>

            <!-- Tecido Mole -->
            <td>{{ $item['tecido_mole_0'] ?? 0 }}</td>
            <td>{{ $item['tecido_mole_1'] ?? 0 }}</td>
            <td>{{ $item['tecido_mole_2'] ?? 0 }}</td>
            <td>{{ $item['tecido_mole_total'] ?? 0 }}</td>
        </tr>
        @endforeach
    </tbody>
</table>