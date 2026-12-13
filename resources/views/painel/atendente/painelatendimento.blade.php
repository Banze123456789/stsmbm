<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Painel Atendimento</title>

<link rel="stylesheet"

      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>

:root {

    --blue: #0d6efd;

    --blue-dark: #123f7a;

    --blue-soft: #edf6ff;

    --green: #16a765;

    --red: #e9344b;

    --gray: #687991;

    --text: #13233d;

    --border: #d9e5f2;

    --bg: #f3f7fb;

}

* {

    box-sizing: border-box;

}

body {

    margin: 0;

    font-family: "Segoe UI", Arial, sans-serif;

    background: linear-gradient(180deg, #f7fbff 0%, var(--bg) 100%);

    color: var(--text);

}

.page {

    width: 100%;

    max-width: 1500px;

    margin: 0 auto;

    padding: 14px;

}

/* CABEÇALHO */

.panel-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    padding: 13px 16px;

    margin-bottom: 11px;

    color: #fff;

    background: linear-gradient(135deg, #123f7a, #0d56a8);

    border-radius: 13px;

    box-shadow: 0 6px 18px rgba(18, 63, 122, .16);

}

.panel-title {

    display: flex;

    align-items: center;

    gap: 11px;

    min-width: 0;

}

.panel-icon {

    width: 39px;

    height: 39px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex: 0 0 auto;

    background: rgba(255,255,255,.13);

    color: #6cc5ff;

    font-size: 18px;

}

.panel-title h1 {

    margin: 0;

    font-size: 17px;

    font-weight: 700;

    line-height: 1.2;

}

.panel-title small {

    display: block;

    margin-top: 3px;

    color: rgba(255,255,255,.78);

    font-size: 11px;

}

.header-info {

    display: flex;

    align-items: center;

    gap: 8px;

    flex: 0 0 auto;

}

.info-pill {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 7px 10px;

    border-radius: 8px;

    background: rgba(255,255,255,.11);

    border: 1px solid rgba(255,255,255,.12);

    font-size: 11px;

    white-space: nowrap;

}

.exit-btn {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 8px 11px;

    border: 0;

    border-radius: 8px;

    background: #ef3340;

    color: #fff;

    font-size: 11px;

    font-weight: 700;

    cursor: pointer;

    text-decoration: none;

}

.exit-btn:hover {

    background: #d92735;

    color: #fff;

    text-decoration: none;

}

/* FILTRO */

.filter-card {

    background: #fff;

    border: 1px solid var(--border);

    border-radius: 12px;

    box-shadow: 0 4px 15px rgba(27, 63, 105, .06);

    margin-bottom: 11px;

    overflow: visible;

}

.filter-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 9px 13px;

    border-bottom: 1px solid #e7eef6;

}

.filter-title {

    display: flex;

    align-items: center;

    gap: 8px;

    font-size: 13px;

    font-weight: 700;

}

.filter-title i {

    color: var(--blue);

}

.filter-help {

    color: var(--gray);

    font-size: 10px;

}

.filter-body {

    padding: 10px 13px;

}

#filtroFila {

    width: 100%;

    min-height: 43px;

}

.fila-filter {

    position: relative;

    z-index: 100;

    width: 100%;

}

.fila-filter-toggle {

    width: 100%;

    min-height: 42px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    padding: 8px 12px;

    border: 1px solid #b9d7fb;

    border-radius: 9px;

    background: #fff;

    color: #254467;

    font-size: 12px;

    font-weight: 600;

    cursor: pointer;

    box-shadow: inset 0 1px 0 rgba(255,255,255,.7);

}

.fila-filter-toggle:hover,

.fila-filter.open .fila-filter-toggle {

    border-color: #68aefc;

    box-shadow: 0 0 0 3px rgba(13,110,253,.08);

}

.fila-filter-toggle > span {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    min-width: 0;

}

.fila-filter-toggle i {

    color: var(--blue);

}

.fila-filter-current {

    display: inline-flex !important;

    align-items: center;

    gap: 9px;

    min-width: 0;

}

.fila-filter-icon {

    width: 30px;

    height: 30px;

    display: inline-flex !important;

    align-items: center;

    justify-content: center;

    flex: 0 0 auto;

    border-radius: 8px;

    background: #eaf3ff;

    color: var(--blue);

}

.fila-filter-current > span:last-child {

    display: flex !important;

    flex-direction: column;

    align-items: flex-start;

    min-width: 0;

}

.fila-filter-current strong {

    color: #18385f;

    font-size: 11px;

    line-height: 1.1;

}

.fila-filter-current small {

    margin-top: 2px;

    color: #71859d;

    font-size: 10px;

    white-space: nowrap;

    max-width: 420px;

    overflow: hidden;

    text-overflow: ellipsis;

}

.fila-filter-toggle-right {

    display: inline-flex !important;

    align-items: center;

    gap: 8px;

    flex: 0 0 auto;

}

.fila-filter-count {

    padding: 4px 8px;

    border-radius: 999px;

    background: #edf5ff;

    color: #0d6efd;

    font-size: 9px;

    font-weight: 800;

}

.fila-filter-menu {

    display: none;

    position: absolute;

    z-index: 9999;

    left: 0;

    right: 0;

    top: calc(100% + 5px);

    background: #fff;

    border: 1px solid #cbdced;

    border-radius: 10px;

    box-shadow: 0 14px 32px rgba(23, 55, 95, .16);

    overflow: hidden;

}

.fila-filter.open .fila-filter-menu {

    display: block;

}

.fila-filter-search {

    position: relative;

    padding: 9px;

    border-bottom: 1px solid #e7eef6;

    background: #fbfdff;

}

.fila-filter-search i {

    position: absolute;

    left: 20px;

    top: 50%;

    transform: translateY(-50%);

    color: #7d96b1;

}

.fila-filter-search input {

    width: 100%;

    height: 34px;

    padding: 7px 10px 7px 31px;

    border: 1px solid #d3e0ee;

    border-radius: 7px;

    outline: none;

    font-size: 12px;

}

.fila-filter-search input:focus {

    border-color: #70b3ff;

    box-shadow: 0 0 0 3px rgba(13,110,253,.08);

}

.fila-filter-all,

.fila-filter-option {

    display: flex;

    align-items: center;

    gap: 8px;

    min-height: 34px;

    padding: 7px 11px;

    margin: 0;

    color: #29425f;

    font-size: 11px;

    cursor: pointer;

}

.fila-filter-all {

    border-bottom: 1px solid #e7eef6;

    background: #f7fbff;

    font-weight: 700;

}

.fila-filter-option:hover,

.fila-filter-all:hover {

    background: #f1f7ff;

}

.fila-filter-option input,

.fila-filter-all input {

    width: 14px;

    height: 14px;

    margin: 0;

    accent-color: var(--blue);

}

.fila-filter-options {

    max-height: 260px;

    min-height: 34px;

    overflow-y: auto;

    background: #fff;

}

.fila-filter-option span {

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}

.fila-filter-footer {

    display: flex;

    justify-content: flex-end;

    gap: 6px;

    padding: 8px;

    border-top: 1px solid #e7eef6;

    background: #fbfdff;

}

.fila-filter-footer button {

    border: 0;

    border-radius: 7px;

    padding: 7px 11px;

    font-size: 11px;

    font-weight: 700;

    cursor: pointer;

}

#filaFilterClear {

    background: #eef2f6;

    color: #52657d;

}

#filaFilterApply {

    background: var(--blue);

    color: #fff;

}

#filaFilterClear:hover,

#filaFilterApply:hover {

    filter: brightness(.96);

}

@media (max-width: 900px) {

    .patient-card {

    column-gap: 18px;

        grid-template-columns: minmax(0, 1fr) auto;

    }

    .waiting-time-center {

        grid-column: 1 / 2;

        grid-row: 2;

        justify-self: start;

        width: auto;

        min-width: 150px;

        margin: 5px 0 0;

    }

    .patient-actions {

        grid-column: 2;

        grid-row: 1 / span 2;

    }

}

@media (max-width: 600px) {

    .fila-filter-menu {

        position: fixed;

        left: 10px;

        right: 10px;

        top: 120px;

        max-height: calc(100vh - 135px);

    }

    .fila-filter-options {

        max-height: calc(100vh - 310px);

    }

}

/* ÁREA DA FILA */

.queue-card {

    position: relative;

    z-index: 1;

    background: #fff;

    border: 1px solid var(--border);

    border-radius: 12px;

    box-shadow: 0 4px 15px rgba(27, 63, 105, .06);

    overflow: hidden;

}

.queue-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    padding: 10px 13px;

    border-bottom: 1px solid #e7eef6;

}

.queue-title {

    display: flex;

    align-items: center;

    gap: 8px;

    font-size: 13px;

    font-weight: 700;

}

.queue-title i {

    color: var(--blue);

}

.live {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    color: var(--green);

    font-size: 10px;

    font-weight: 700;

}

.live::before {

    content: "";

    width: 7px;

    height: 7px;

    border-radius: 50%;

    background: var(--green);

    box-shadow: 0 0 0 3px rgba(22,167,101,.12);

}

/* PACIENTES */

#lista-fila {

    padding: 9px;

    transition: opacity .15s ease;

}

.patient-card {

    position: relative;

    display: grid;

    grid-template-columns: minmax(0, 1fr) 210px auto;

    align-items: center;

    column-gap: 18px;

    min-height: 72px;

    margin-bottom: 7px;

    padding: 9px 12px;

    border: 1px solid var(--border);

    border-left: 4px solid var(--blue);

    border-radius: 10px;

    background: #fff;

    box-shadow: 0 2px 8px rgba(25, 62, 104, .05);

    transition: .16s ease;

}

.patient-card:last-child {

    margin-bottom: 0;

}

.patient-card:hover {

    transform: translateY(-1px);

    border-color: #b9d3ee;

    box-shadow: 0 5px 13px rgba(25, 62, 104, .08);

}

.patient-card.chamado {

    border-left: 5px solid #dc3545;

    border-color: #f0c2c7;

    border-left-color: #dc3545;

    background: linear-gradient(90deg, #fff0f2 0%, #fff8f8 48%, #fff 100%);

    box-shadow: 0 3px 12px rgba(220,53,69,.12);

}

.patient-card.chamado::before {

    content: "CHAMADO";

    position: absolute;

    top: 7px;

    right: 10px;

    z-index: 3;

    padding: 3px 7px;

    border-radius: 999px;

    background: #ffe0e4;

    color: #c82333;

    font-size: 8px;

    font-weight: 800;

    letter-spacing: .35px;

}

.patient-card.chamado .patient-name {

    color: #a51f2d;

}

.patient-main {

    display: flex;

    align-items: center;

    min-width: 0;

    flex: 1 1 auto;

}

.patient-position {

    width: 35px;

    height: 35px;

    border-radius: 9px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex: 0 0 auto;

    background: var(--blue-soft);

    color: var(--blue);

    font-size: 12px;

    font-weight: 800;

}

.patient-card.chamado .patient-position {

    background: #ffe5e8;

    color: var(--red);

}

.patient-info {

    grid-column: 1;

    min-width: 0;

    width: 100%;

}

.patient-name {

    font-size: 15px;

    font-weight: 750;

    color: var(--text);

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;

    line-height: 1.2;

}

.patient-meta {

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 7px 12px;

    margin-top: 5px;

    color: var(--gray);

    font-size: 10px;

}

.patient-meta span {

    display: inline-flex;

    align-items: center;

    gap: 4px;

}

.patient-meta i {

    color: #7391b1;

}

.queue-tag {

    font-weight: 700;

    color: var(--blue);

}

.waiting-time {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding: 7px 10px;

    border-radius: 8px;

    background: #fff8e8;

    color: #8a6500;

    font-size: 10px;

    box-sizing: border-box;

}

.waiting-time-center {

    justify-content: center;

    align-self: center;

    justify-self: center;

    width: 190px;

    min-width: 190px;

    max-width: 190px;

    justify-self: center;

    margin: 0 auto;

    padding: 8px 10px;

    border: 1px solid #f2dfaa;

    border-radius: 8px;

    background: #fff9e9;

    box-sizing: border-box;

}

.waiting-label {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    color: #71859d;

    white-space: nowrap;

}

.waiting-label i {

    color: #e79b00;

    font-size: 14px;

}

.waiting-time i {

    color: #e79b00;

}

.waiting-value {

    color: #b86f00;

    font-weight: 800;

}

.patient-actions {

    grid-column: 3;

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 5px;

    min-width: max-content;

    padding-right: 2px;

}

.btn {

    min-height: 32px;

    padding: 7px 10px;

    border: 0;

    border-radius: 7px;

    color: #fff;

    font-size: 10px;

    font-weight: 800;

    cursor: pointer;

    white-space: nowrap;

    transition: .15s ease;

}

.btn:hover {

    transform: translateY(-1px);

    filter: brightness(.96);

}

.btn-call {

    background: var(--blue);

}

.btn-evasion {

    background: var(--red);

}

.btn-finish {

    background: #64748b;

}



/* FILTRO COMPACTO */

.fila-filter {

    position: relative;

    width: 100%;

}

.fila-filter-toggle {

    width: 100%;

    min-height: 42px;

    padding: 9px 12px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    border: 1px solid #cbdbea;

    border-radius: 8px;

    background: #fff;

    color: #344766;

    font-size: 12px;

    cursor: pointer;

    text-align: left;

}

.fila-filter-toggle:hover,

.fila-filter.open .fila-filter-toggle {

    border-color: #73b2ff;

    box-shadow: 0 0 0 3px rgba(13,110,253,.08);

}

.fila-filter-toggle > span {

    display: flex;

    align-items: center;

    gap: 7px;

}

.fila-filter-toggle > span i {

    color: var(--blue);

}

.fila-filter-menu {

    position: absolute;

    z-index: 1000;

    top: calc(100% + 5px);

    left: 0;

    right: 0;

    display: none;

    background: #fff;

    border: 1px solid #cbdbea;

    border-radius: 9px;

    box-shadow: 0 10px 28px rgba(25,62,104,.16);

    overflow: hidden;

}

.fila-filter.open .fila-filter-menu {

    display: block;

}

.fila-filter-search {

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 9px;

    border-bottom: 1px solid #e7eef6;

}

.fila-filter-search i {

    color: #7990aa;

}

.fila-filter-search input {

    width: 100%;

    border: 0;

    outline: 0;

    font-size: 12px;

    color: var(--text);

}

.fila-filter-all,

.fila-filter-option {

    display: flex;

    align-items: center;

    gap: 8px;

    min-height: 34px;

    padding: 7px 10px;

    margin: 0;

    font-size: 11px;

    cursor: pointer;

}

.fila-filter-all {

    font-weight: 700;

    color: var(--blue-dark);

    background: #f5f9ff;

    border-bottom: 1px solid #e7eef6;

}

.fila-filter-option:hover {

    background: #f6faff;

}

.fila-filter-option input,

.fila-filter-all input {

    accent-color: var(--blue);

}

.fila-filter-options {

    max-height: 220px;

    overflow-y: auto;

}

.fila-filter-footer {

    display: flex;

    justify-content: flex-end;

    gap: 6px;

    padding: 8px 10px;

    border-top: 1px solid #e7eef6;

    background: #fbfdff;

}

.fila-filter-footer button {

    border: 0;

    border-radius: 6px;

    padding: 6px 10px;

    font-size: 10px;

    font-weight: 700;

    cursor: pointer;

}

#filaFilterClear {

    background: #edf1f5;

    color: #53657b;

}

#filaFilterApply {

    background: var(--blue);

    color: #fff;

}

/* RESPONSIVO */

@media (max-width: 850px) {

    .panel-header {

        align-items: flex-start;

    }

    .header-info {

        flex-wrap: wrap;

        justify-content: flex-end;

    }

    .patient-card {

        align-items: flex-start;

    }

    .patient-actions {

        flex-direction: column;

    }

    .btn {

        width: 90px;

    }

}

@media (max-width: 600px) {

    .patient-card.chamado::before {

        position: absolute;

        top: 7px;

        right: 8px;

        display: block;

        margin: 0;

        z-index: 3;

    }

    .page {

        padding: 8px;

    }

    .panel-header {

        flex-direction: column;

    }

    .header-info {

        width: 100%;

        justify-content: space-between;

    }

    .info-pill {

        flex: 1;

        justify-content: center;

    }

    .exit-btn {

        flex: 0 0 auto;

    }

    .patient-card {

        flex-direction: column;

        align-items: stretch;

    }

    .patient-actions {

        flex-direction: row;

        width: 100%;

    }

    .btn {

        flex: 1;

        width: auto;

    }

    .patient-meta {

        align-items: flex-start;

        flex-direction: column;

        gap: 3px;

    }

}


/* ===== CAMADA VISUAL SIS20 - MELHORIA SEM ALTERAR O FLUXO ===== */
.page {
    max-width: 1650px;
    padding: 12px;
}

.panel-header {
    min-height: 62px;
    padding: 12px 15px;
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(18, 63, 122, .15);
}

.panel-title h1 {
    font-size: 18px;
    letter-spacing: -.25px;
}

.panel-title small {
    font-size: 10px;
}

.header-info {
    gap: 6px;
}

.info-pill {
    min-height: 34px;
    padding: 6px 9px;
    border-radius: 9px;
    font-size: 10px;
}

.exit-btn {
    min-height: 34px;
    padding: 7px 10px;
    border-radius: 9px;
    font-size: 10px;
    box-shadow: 0 5px 12px rgba(239, 51, 64, .16);
}

.header-live-summary {
    display: flex;
    align-items: center;
    gap: 6px;
    flex: 0 0 auto;
}

.summary-pill {
    min-width: 82px;
    min-height: 34px;
    padding: 5px 8px;
    border-radius: 9px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.12);
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.summary-pill > i {
    color: #8fd2ff;
    font-size: 12px;
}

.summary-pill span {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    line-height: 1;
}

.summary-pill small {
    color: rgba(255,255,255,.72);
    font-size: 8px;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.summary-pill strong {
    margin-top: 2px;
    color: #fff;
    font-size: 13px;
}

.summary-called > i {
    color: #ff9ea9;
}

.filter-card,
.queue-card {
    border-radius: 14px;
    box-shadow: 0 5px 18px rgba(27, 63, 105, .055);
}

.filter-header,
.queue-header {
    min-height: 43px;
    padding: 9px 13px;
}

.filter-title,
.queue-title {
    font-size: 12px;
}

.filter-help,
.live {
    font-size: 9px;
}

.filter-body {
    padding: 9px 12px 10px;
}

.fila-filter-toggle {
    min-height: 43px;
    border-radius: 10px;
    font-size: 11px;
    background: linear-gradient(180deg, #fff, #fbfdff);
}

.fila-filter-menu {
    border-radius: 11px;
    box-shadow: 0 16px 36px rgba(23, 55, 95, .18);
}

.queue-header {
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
}

#lista-fila {
    padding: 8px;
    background: #fbfdff;
}

.patient-card {
    min-height: 76px;
    margin-bottom: 6px;
    padding: 9px 11px;
    border-radius: 11px;
    border-color: #e0e8f1;
    box-shadow: 0 2px 10px rgba(25, 62, 104, .045);
}

.patient-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 16px rgba(25, 62, 104, .08);
}

.patient-position {
    width: 34px;
    height: 34px;
    border-radius: 9px;
}

.patient-name {
    font-size: 14px;
}

.patient-meta {
    margin-top: 4px;
    gap: 6px 11px;
    font-size: 9.5px;
}

.waiting-time-center {
    width: 185px;
    min-width: 185px;
    padding: 7px 9px;
}

.waiting-label,
.waiting-time,
.waiting-value {
    font-size: 9.5px;
}

.patient-actions {
    gap: 4px;
}

.btn {
    min-height: 31px;
    padding: 6px 9px;
    border-radius: 8px;
    font-size: 9.5px;
    box-shadow: 0 3px 8px rgba(30, 55, 90, .08);
}

.btn-call {
    box-shadow: 0 4px 10px rgba(13,110,253,.14);
}

.btn-evasion {
    box-shadow: 0 4px 10px rgba(220,53,69,.12);
}

.btn-finish {
    box-shadow: 0 4px 10px rgba(100,116,139,.10);
}

.patient-card.chamado {
    box-shadow: 0 4px 14px rgba(220,53,69,.10);
}

@media (max-width: 1100px) {
    .header-live-summary {
        display: none;
    }
}

@media (max-width: 850px) {
    .panel-header {
        padding: 11px 12px;
    }
}

@media (max-width: 600px) {
    .page {
        padding: 7px;
    }

    .panel-header {
        margin-bottom: 8px;
        border-radius: 12px;
    }

    .patient-card {
        min-height: 0;
    }
}

</style>

</head>

<body>

<div class="page">

    <header class="panel-header">

        <div class="panel-title">

            <div class="panel-icon">

                <i class="fas fa-desktop"></i>

            </div>

            <div>

                <h1>Painel de Atendimento</h1>

                <small>Gerenciamento da fila em tempo real</small>

            </div>

        </div>

        <div class="header-live-summary" aria-label="Resumo da fila">
            <div class="summary-pill">
                <i class="fas fa-users"></i>
                <span>
                    <small>Pacientes</small>
                    <strong id="resumoPacientes">0</strong>
                </span>
            </div>
            <div class="summary-pill summary-called">
                <i class="fas fa-bullhorn"></i>
                <span>
                    <small>Chamados</small>
                    <strong id="resumoChamados">0</strong>
                </span>
            </div>
        </div>

        <div class="header-info">

            <div class="info-pill">

                <i class="fas fa-building"></i>

                {{ $setor->setor ?? $setor->nome }}

            </div>

            <div class="info-pill">

                <i class="fas fa-desktop"></i>

                {{ $guiche->nome }}

            </div>

            <a href="{{ route('sairguiche') }}" class="exit-btn">

                <i class="fas fa-sign-out-alt"></i>

                Sair do Guichê

            </a>

        </div>

    </header>

    <section class="filter-card">

        <div class="filter-header">

            <div class="filter-title">

                <i class="fas fa-filter"></i>

                Filtrar filas

            </div>

            <div class="filter-help">

                Selecione uma ou mais filas

            </div>

        </div>

        <div class="filter-body">

            <div class="fila-filter" id="filaFilterBox">

                <button type="button" class="fila-filter-toggle" id="filaFilterToggle">

                    <span class="fila-filter-current">

                        <span class="fila-filter-icon"><i class="fas fa-list"></i></span>

                        <span>

                            <strong>Filas</strong>

                            <small id="filaFilterLabel">Todas as filas</small>

                        </span>

                    </span>

                    <span class="fila-filter-toggle-right">

                        <span id="filaFilterCount" class="fila-filter-count">Todas</span>

                        <i class="fas fa-chevron-down"></i>

                    </span>

                </button>

                <div class="fila-filter-menu" id="filaFilterMenu">

                    <div class="fila-filter-search">

                        <i class="fas fa-search"></i>

                        <input type="text" id="filaFilterSearch" placeholder="Pesquisar fila...">

                    </div>

                    <label class="fila-filter-all">

                        <input type="checkbox" id="filaFilterAll">

                        <span>Todas as filas</span>

                    </label>

                    <div class="fila-filter-options" id="filaFilterOptions">

                        @foreach($filasFiltro as $filaFiltro)

                            <label class="fila-filter-option" data-name="{{ strtolower($filaFiltro->nome) }}">

                                <input type="checkbox" value="{{ $filaFiltro->id }}">

                                <span>{{ $filaFiltro->nome }}</span>

                            </label>

                        @endforeach

                    </div>

                    <div class="fila-filter-footer">

                        <button type="button" id="filaFilterClear">Limpar</button>

                        <button type="button" id="filaFilterApply">Aplicar filtro</button>

                    </div>

                </div>

            </div>

            <select id="filtroFila" multiple hidden aria-hidden="true">

                @foreach($filasFiltro as $filaFiltro)

                    <option value="{{ $filaFiltro->id }}">{{ $filaFiltro->nome }}</option>

                @endforeach

            </select>

        </div>

    </section>

    <section class="queue-card">

        <div class="queue-header">

            <div class="queue-title">

                <i class="fas fa-users"></i>

                Pacientes na fila

            </div>

            <div class="live">

                Atualização em tempo real

            </div>

        </div>

        <div id="lista-fila">

@foreach($filas as $fila)

    <div class="patient-card {{ $fila->chamado_em ? 'chamado' : '' }}"

         data-entrada="{{ $fila->entrada_em }}">

        <div class="patient-main">

            <div class="patient-info">

                <div class="patient-name">{{ $fila->paciente }}</div>

                <div class="patient-meta">

                    <span class="queue-tag">

                        <i class="fas fa-list"></i>

                        {{ $fila->fila }}

                    </span>

                    <span>

                        <i class="far fa-clock"></i>

                        Entrada: <span class="data-br">{{ $fila->entrada_em }}</span>

                    </span>

                    <span>

                        <i class="fas fa-bullhorn"></i>

                        Última chamada:

                        <span class="data-br">{{ $fila->chamado_em ?? '' }}</span>

                    </span>

                </div>



            </div>

        </div>



        <div class="waiting-time waiting-time-center"

             data-waiting-from="{{ $fila->entrada_em }}">

            <span class="waiting-label">

                <i class="far fa-clock"></i>

                <span>Tempo na fila</span>

            </span>

            <span class="waiting-value">calculando...</span>

        </div>

        <div class="patient-actions">

            <button class="btn btn-call" onclick="chamar({{ $fila->id }})">

                <i class="fas fa-bullhorn"></i>

                CHAMAR

            </button>

            <button class="btn btn-evasion" onclick="evasao({{ $fila->id }})">

                <i class="fas fa-user-times"></i>

                EVASÃO

            </button>

            <button class="btn btn-finish" onclick="finalizar({{ $fila->id }})">

                <i class="fas fa-check"></i>

                FINALIZAR

            </button>

        </div>

    </div>

@endforeach

        </div>
    </section>

    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@vite('resources/js/app.js')

<script>

const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', function () {
    const inicial = Array.from(document.querySelectorAll('#lista-fila .patient-card')).map(card => ({
        chamado_em: card.classList.contains('chamado')
    }));
    atualizarResumoFila(inicial);
});

function atualizarResumoFila(lista) {
    const itens = Array.isArray(lista) ? lista : [];
    const total = itens.length;
    const chamados = itens.filter(item => item && item.chamado_em).length;

    const totalEl = document.getElementById('resumoPacientes');
    const chamadosEl = document.getElementById('resumoChamados');

    if (totalEl) totalEl.textContent = total;
    if (chamadosEl) chamadosEl.textContent = chamados;
}

function obterFilasSelecionadas() {

    return Array.from(

        document.getElementById('filtroFila').selectedOptions

    ).map(op => op.value);

}

function limparGuiches() {

    fetch('/guiche/limpar', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': token

        }

    });

}

// roda a cada 30 segundos

//setInterval(limparGuiches, 30000);



function chamar(id) {

    fetch('/chamar/' + id)

        .then(res => res.json())

        .then(data => {

            if (data.success) {

                Swal.fire({

                    icon: 'success',

                    title: 'Chamando',

                    text: 'Paciente: ' + data.paciente,

                    confirmButtonText: 'OK'

                }).then(() => {

                    carregarFila(); // 🔥 ATUALIZA SÓ A LISTA

                });

            } else {

                Swal.fire({

                    icon: 'error',

                    title: 'Erro',

                    text: 'Erro ao chamar paciente',

                    confirmButtonText: 'OK'

                });

            }

        });

}

let filaRequestEmAndamento = false;

function carregarFila() {

    if (filaRequestEmAndamento) return;

    filaRequestEmAndamento = true;

    // Filas selecionadas no filtro

    const filasSelecionadas = Array.from(

        document.getElementById('filtroFila')?.selectedOptions || []

    ).map(op => op.value);

    let url = '/fila/lista';

    if (filasSelecionadas.length > 0) {

        url += '?filas=' + filasSelecionadas.join(',');

    }

    fetch(url)

        .then(res => res.json())

        .then(data => {

            const container = document.getElementById('lista-fila');

            container.style.opacity = '0.4';

            const buffer = document.createElement('div');

            let html = '';

            data.forEach(fila => {

                let chamado = fila.chamado_em ? 'chamado' : '';

                html += `

                <div class="patient-card ${chamado}"

                     data-entrada="${fila.entrada_em || ''}">

                    <div class="patient-main">

                        <div class="patient-info">

                            <div class="patient-name">${fila.paciente}</div>

                            <div class="patient-meta">

                                <span class="queue-tag"

                                      style="${fila.cor && fila.cor !== 'null' ? 'color:' + fila.cor : ''}">

                                    <i class="fas fa-list"></i>

                                    ${fila.fila}

                                </span>

                                <span>

                                    <i class="far fa-clock"></i>

                                    Entrada: ${formatarData(fila.entrada_em)}

                                </span>

                                <span>

                                    <i class="fas fa-bullhorn"></i>

                                    Última chamada:

                                    ${formatarData(fila.chamado_em)}

                                </span>

                            </div>



                        </div>

                    </div>

                    <div class="waiting-time waiting-time-center"

                         data-waiting-from="${fila.entrada_em || ''}">

                        <span class="waiting-label">

                            <i class="far fa-clock"></i>

                            <span>Tempo na fila</span>

                        </span>

                        <span class="waiting-value">calculando...</span>

                    </div>

                    <div class="patient-actions">

                        <button class="btn btn-call"

                                onclick="chamar(${fila.id})">

                            <i class="fas fa-bullhorn"></i>

                            CHAMAR

                        </button>

                        <button class="btn btn-evasion"

                                onclick="evasao(${fila.id})">

                            <i class="fas fa-user-times"></i>

                            EVASÃO

                        </button>

                        <button class="btn btn-finish"

                                onclick="finalizar(${fila.id})">

                            <i class="fas fa-check"></i>

                            FINALIZAR

                        </button>

                    </div>

                </div>`;

            });

            buffer.innerHTML = html;

            container.replaceChildren(...buffer.children);

            // Atualiza imediatamente o tempo de espera dos pacientes recém-renderizados.

            atualizarTemposDeFila();

            requestAnimationFrame(() => {

                container.style.opacity = '1';

            });

        })

        .catch(error => {

            console.error('Erro ao carregar fila:', error);

        })

        .finally(() => {

            filaRequestEmAndamento = false;

        });

}

function formatarData(data) {

    if (!data) return 'Nunca chamado';

    let d = new Date(data);

    return d.toLocaleString('pt-BR', {

        day: '2-digit',

        month: '2-digit',

        year: 'numeric',

        hour: '2-digit',

        minute: '2-digit'

    });

}

function aplicarDatas() {

    document.querySelectorAll('.data-br').forEach(el => {

        el.innerText = formatarData(el.innerText);

    });

}

// roda ao carregar

aplicarDatas();

// atualiza automaticamente

//setInterval(carregarFila, 3000);

//carregarFila();

async function iniciar() {

 //console.log(aqui);

    const filtroSelect = document.getElementById('filtroFila');

    const filtroBox = document.getElementById('filaFilterBox');

    const filtroToggle = document.getElementById('filaFilterToggle');

    const filtroMenu = document.getElementById('filaFilterMenu');

    const filtroLabel = document.getElementById('filaFilterLabel');

    const filtroSearch = document.getElementById('filaFilterSearch');

    const filtroAll = document.getElementById('filaFilterAll');

    const filtroClear = document.getElementById('filaFilterClear');

    const filtroApply = document.getElementById('filaFilterApply');

    function sincronizarFiltro() {

        const selecionados = Array.from(

            document.querySelectorAll('#filaFilterOptions input[type="checkbox"]:checked')

        ).map(input => input.value);

        Array.from(filtroSelect.options).forEach(option => {

            option.selected = selecionados.includes(option.value);

        });

        const filtroCount = document.getElementById('filaFilterCount');

        if (selecionados.length === 0) {

            filtroLabel.textContent = 'Todas as filas';

            if (filtroCount) filtroCount.textContent = 'Todas';

        } else if (selecionados.length === 1) {

            const option = filtroSelect.querySelector('option[value="' + selecionados[0] + '"]');

            filtroLabel.textContent = option ? option.textContent.trim() : '1 fila selecionada';

            if (filtroCount) filtroCount.textContent = '1 selecionada';

        } else {

            filtroLabel.textContent = selecionados.length + ' filas selecionadas';

            if (filtroCount) filtroCount.textContent = selecionados.length + ' selecionadas';

        }

    }

    filtroToggle.addEventListener('click', function () {

        filtroBox.classList.toggle('open');

        if (filtroBox.classList.contains('open')) filtroSearch.focus();

    });

    document.querySelectorAll('#filaFilterOptions input[type="checkbox"]').forEach(input => {

        input.addEventListener('change', function () {

            sincronizarFiltro();

            filtroAll.checked = document.querySelectorAll('#filaFilterOptions input:checked').length ===

                document.querySelectorAll('#filaFilterOptions input').length;

        });

    });

    filtroAll.addEventListener('change', function () {

        document.querySelectorAll('#filaFilterOptions input[type="checkbox"]').forEach(input => {

            input.checked = filtroAll.checked;

        });

        sincronizarFiltro();

    });

    filtroClear.addEventListener('click', function () {

        document.querySelectorAll('#filaFilterOptions input[type="checkbox"]').forEach(input => {

            input.checked = false;

        });

        filtroAll.checked = false;

        sincronizarFiltro();

    });

    filtroApply.addEventListener('click', function () {

        sincronizarFiltro();

        filtroBox.classList.remove('open');

        carregarFila();

    });

    filtroSearch.addEventListener('input', function () {

        const termo = this.value.toLowerCase().trim();

        document.querySelectorAll('#filaFilterOptions .fila-filter-option').forEach(item => {

            item.style.display = item.dataset.name.includes(termo) ? 'flex' : 'none';

        });

    });

    document.addEventListener('click', function (event) {

        if (!filtroBox.contains(event.target)) {

            filtroBox.classList.remove('open');

        }

    });

    sincronizarFiltro();

    /*

    |--------------------------------------------------------------------------

    | Laravel Echo / Reverb - Atualização da fila

    |--------------------------------------------------------------------------

    |

    | O Reverb sinaliza que a fila da unidade foi alterada.

    | A função carregarFila() continua responsável pela consulta e renderização.

    |

    */

    function assinarReverbPainelFila() {

        if (!window.Echo) {

            console.log(

                '🟠 REVERB AINDA NÃO DISPONÍVEL. Aguardando carregamento do Echo.'

            );

            setTimeout(assinarReverbPainelFila, 500);

            return;

        }

        const idUnidadePainel = "{{ auth()->user()->idunidade }}";

        console.log(

            '🟡 ASSINANDO CANAL FILA:',

            `painel.fila.unidade.${idUnidadePainel}`

        );

        window.Echo

            .private(`painel.fila.unidade.${idUnidadePainel}`)

            .listen('.painel.fila.atualizada', function (event) {

                console.log(

                    '🟢 PAINEL FILA REVERB RECEBIDO:',

                    event

                );

                carregarFila();

            });

        console.log(

            '🟢 CANAL FILA ASSINADO:',

            `painel.fila.unidade.${idUnidadePainel}`

        );

    }

    assinarReverbPainelFila();

    try {

        // 🔥 1. limpa guichês antes de tudo

        await fetch('/guiche/limpar', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN': token

            }

        });

        // 🔥 2. agora carrega a fila (sem dados antigos)

        carregarFila();

        // 🔄 3. atualiza a fila a cada 3s

        // A atualização da fila agora é feita pelo Laravel Reverb.

        // A consulta inicial e a troca de filtro continuam chamando carregarFila().



        // 🔄 4. mantém o ping

        setInterval(() => {

            fetch('/guiche/ping', {

                method: 'POST',

                headers: {

                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN': token

                },

                body: JSON.stringify({

                    guiche_id: "{{ session('guiche_id') }}"

                })

            });

        }, 20000);

    } catch (e) {

        console.error('Erro ao iniciar:', e);

    }

}

window.addEventListener('load', iniciar);

function finalizar(id) {

    Swal.fire({

        title: 'Tem certeza?',

        text: "O atendimento será finalizado!",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#28a745',

        cancelButtonColor: '#dc3545',

        confirmButtonText: 'Sim, finalizar',

        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            fetch('/finalizar/' + id)

                .then(res => res.json())

                .then(data => {

                    if (data.success) {

                        Swal.fire({

                            icon: 'success',

                            title: 'Finalizado',

                            text: 'Atendimento finalizado com sucesso',

                            confirmButtonText: 'OK'

                        }).then(() => {

                            carregarFila();

                        });

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Erro',

                            text: 'Erro ao finalizar atendimento',

                            confirmButtonText: 'OK'

                        });

                    }

                });

        }

    });

}



function evasao(id) {

    Swal.fire({

        title: 'Confirmar evasão?',

        text: "O paciente será marcado como evadido!",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc3545',

        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sim, evadir',

        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            fetch('/evasao/' + id)

                .then(res => res.json())

                .then(data => {

                    if (data.success) {

                        Swal.fire({

                            icon: 'success',

                            title: 'Evasão',

                            text: 'Paciente evadido com sucesso',

                            confirmButtonText: 'OK'

                        }).then(() => {

                            carregarFila();

                        });

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Erro',

                            text: 'Erro ao evadir o atendimento',

                            confirmButtonText: 'OK'

                        });

                    }

                });

        }

    });

}



</script>

<script>

function parseDataFila(valor) {

    if (!valor) return null;

    let texto = String(valor).trim();

    // Laravel/PostgreSQL: YYYY-MM-DD HH:mm:ss

    const isoSql = texto.match(

        /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?/

    );

    if (isoSql) {

        return new Date(

            Number(isoSql[1]),

            Number(isoSql[2]) - 1,

            Number(isoSql[3]),

            Number(isoSql[4]),

            Number(isoSql[5]),

            Number(isoSql[6] || 0)

        );

    }

    // Caso venha como DD/MM/YYYY HH:mm ou DD/MM/YYYY, HH:mm

    const br = texto.match(

        /^(\d{2})\/(\d{2})\/(\d{4})[ ,T]+(\d{2}):(\d{2})(?::(\d{2}))?/

    );

    if (br) {

        return new Date(

            Number(br[3]),

            Number(br[2]) - 1,

            Number(br[1]),

            Number(br[4]),

            Number(br[5]),

            Number(br[6] || 0)

        );

    }

    const data = new Date(texto);

    return isNaN(data.getTime()) ? null : data;

}

function formatarTempoFila(valor) {

    const entrada = parseDataFila(valor);

    if (!entrada) return '--';

    let segundos = Math.max(0, Math.floor((Date.now() - entrada.getTime()) / 1000));

    const minutos = Math.floor(segundos / 60);

    const horas = Math.floor(minutos / 60);

    const mins = minutos % 60;

    return horas > 0 ? horas + 'h ' + String(mins).padStart(2, '0') + 'min' : mins + ' min';

}

function atualizarTemposDeFila() {

    document.querySelectorAll('.waiting-time').forEach(function (el) {

        const valor = el.querySelector('.waiting-value');

        if (valor) valor.textContent = formatarTempoFila(el.dataset.waitingFrom);

    });

}

setInterval(atualizarTemposDeFila, 60000);

window.addEventListener('load', function () {

    atualizarTemposDeFila();

});

</script>

</body>

</html>