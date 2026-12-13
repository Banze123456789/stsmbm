<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cta_setores_recebimento') && !Schema::hasTable('malote_cta_setores_recebimento')) {
            Schema::rename('cta_setores_recebimento', 'malote_cta_setores_recebimento');
        }
        if (Schema::hasTable('cta_setores_usuarios') && !Schema::hasTable('malote_cta_setores_usuarios')) {
            Schema::rename('cta_setores_usuarios', 'malote_cta_setores_usuarios');
        }
        if (Schema::hasTable('protocolos_envio') && !Schema::hasTable('malote_protocolos')) {
            Schema::rename('protocolos_envio', 'malote_protocolos');
        }
        if (Schema::hasTable('protocolos_envio_itens') && !Schema::hasTable('malote_protocolo_itens')) {
            Schema::rename('protocolos_envio_itens', 'malote_protocolo_itens');
        }
        if (Schema::hasTable('malotes_envio') && !Schema::hasTable('malote_envios')) {
            Schema::rename('malotes_envio', 'malote_envios');
        }
        if (Schema::hasTable('malote_envio_protocolos') && !Schema::hasTable('malote_envio_protocolos')) {
            Schema::rename('malote_envio_protocolos', 'malote_envio_protocolos');
        }
        if (Schema::hasTable('protocolo_envio_movimentacoes') && !Schema::hasTable('malote_protocolo_movimentacoes')) {
            Schema::rename('protocolo_envio_movimentacoes', 'malote_protocolo_movimentacoes');
        }
        if (Schema::hasTable('protocolo_envio_nao_conformidades') && !Schema::hasTable('malote_protocolo_nao_conformidades')) {
            Schema::rename('protocolo_envio_nao_conformidades', 'malote_protocolo_nao_conformidades');
        }
        if (Schema::hasTable('malote_usuarios_acessos') && !Schema::hasTable('malote_usuarios_acessos')) {
            Schema::rename('malote_usuarios_acessos', 'malote_usuarios_acessos');
        }

    }

    public function down(): void
    {
        if (Schema::hasTable('malote_usuarios_acessos') && !Schema::hasTable('malote_usuarios_acessos')) {
            Schema::rename('malote_usuarios_acessos', 'malote_usuarios_acessos');
        }
        if (Schema::hasTable('malote_protocolo_nao_conformidades') && !Schema::hasTable('protocolo_envio_nao_conformidades')) {
            Schema::rename('malote_protocolo_nao_conformidades', 'protocolo_envio_nao_conformidades');
        }
        if (Schema::hasTable('malote_protocolo_movimentacoes') && !Schema::hasTable('protocolo_envio_movimentacoes')) {
            Schema::rename('malote_protocolo_movimentacoes', 'protocolo_envio_movimentacoes');
        }
        if (Schema::hasTable('malote_envio_protocolos') && !Schema::hasTable('malote_envio_protocolos')) {
            Schema::rename('malote_envio_protocolos', 'malote_envio_protocolos');
        }
        if (Schema::hasTable('malote_envios') && !Schema::hasTable('malotes_envio')) {
            Schema::rename('malote_envios', 'malotes_envio');
        }
        if (Schema::hasTable('malote_protocolo_itens') && !Schema::hasTable('protocolos_envio_itens')) {
            Schema::rename('malote_protocolo_itens', 'protocolos_envio_itens');
        }
        if (Schema::hasTable('malote_protocolos') && !Schema::hasTable('protocolos_envio')) {
            Schema::rename('malote_protocolos', 'protocolos_envio');
        }
        if (Schema::hasTable('malote_cta_setores_usuarios') && !Schema::hasTable('cta_setores_usuarios')) {
            Schema::rename('malote_cta_setores_usuarios', 'cta_setores_usuarios');
        }
        if (Schema::hasTable('malote_cta_setores_recebimento') && !Schema::hasTable('cta_setores_recebimento')) {
            Schema::rename('malote_cta_setores_recebimento', 'cta_setores_recebimento');
        }

    }
};
