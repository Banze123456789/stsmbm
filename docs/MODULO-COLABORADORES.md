# Módulo de Colaboradores

## 1. Visão geral

O módulo de Colaboradores mantém o cadastro de profissionais vinculados às unidades. Ele disponibiliza criação, edição, consulta, pesquisa assistida, relatórios e exportação Excel. Também sincroniza dados básicos com a conta de acesso vinculada (`usuarios`) e publica eventos em tempo real para widgets de **Usuários Ativos** e **Aniversariantes**.

O controller é orientado a páginas web: quase todas as ações retornam views Blade ou redirects com mensagens de sessão. A exceção é a busca rápida `GET /colaboradores/search`, que responde JSON.

Principais fontes analisadas:

```text
app/Http/Controllers/ColaboradoresController.php
app/Models/Colaboradores.php
routes/web.php
app/Events/UsuariosAtivosAtualizados.php
app/Events/AniversariantesAtualizados.php
```

## 2. Dependências e integrações

| Dependência | Finalidade no módulo |
| --- | --- |
| Laravel Eloquent | Persistência de `Colaboradores`, `Unidade`, `User` e `Cbo`. |
| `Illuminate\Support\Facades\Auth` | Identifica o usuário autenticado para auditoria e atualização da sessão. |
| `Illuminate\Support\Facades\DB` | Calcula os totais de usuários ativos por unidade e no consolidado. |
| `Illuminate\Validation\Rule` | Garante CPF único na edição, ignorando o próprio colaborador. |
| `UsuariosAtivosAtualizados` | Evento de broadcast imediato para atualizar o widget de usuários ativos. |
| `AniversariantesAtualizados` | Evento de broadcast imediato para atualizar os widgets de aniversariantes. |
| Laravel Reverb/Echo (infraestrutura de broadcast) | Consome os eventos privados publicados pelo módulo. |

Não há `FormRequest`, API Resource, DTO ou service injetado e efetivamente utilizado neste controller. `AniversariantesWidgetService` está importado, mas não é usado; a atualização é feita apenas pela publicação do evento.

### Middleware

O construtor do controller aplica `auth` a todas as suas ações. O resultado de `php artisan route:list` confirma os middlewares `web` e `auth` para as rotas do módulo. Portanto, as requisições web dependem de sessão autenticada e proteção CSRF para métodos não seguros (`POST`, `PUT`, `PATCH` e `DELETE`).

## 3. Rotas e endpoints

### CRUD principal

| Método | URI | Nome | Controller | Entrada | Saída |
| --- | --- | --- | --- | --- | --- |
| GET | `/colaboradores` | `colaboradores.index` | `index` | — | Atualmente não retorna conteúdo. |
| GET | `/colaboradores/create` | `colaboradores.create` | `create` | — | View `colaboradores.create`. |
| POST | `/colaboradores` | `colaboradores.store` | `store` | Corpo do cadastro | Redirect para `buscacolaboradores`. |
| GET | `/colaboradores/{colaboradore}` | `colaboradores.show` | `show` | `id` do colaborador | View `colaboradores.show`. |
| GET | `/colaboradores/{colaboradore}/edit` | `colaboradores.edit` | `edit` | `id` do colaborador | View `colaboradores.edit`. |
| PUT/PATCH | `/colaboradores/{colaboradore}` | `colaboradores.update` | `update` | `id_colab` e corpo da edição | Redirect para `buscacolaboradores`. |
| DELETE | `/colaboradores/{colaboradore}` | `colaboradores.destroy` | `destroy` | `id` do colaborador | Método não implementado. |

> O parâmetro gerado pelo resource é `{colaboradore}`, mas os métodos recebem o identificador simples. Como não há type-hint/model binding, o valor é usado diretamente em `findOrFail()`.

Há ainda um segundo resource para `/odontologia`, que aponta para o mesmo controller e oferece os mesmos métodos com nomes `odontologia.*`. Trata-se de um alias de rota; não existe lógica específica de odontologia no controller.

### Pesquisa, relatórios e utilitários

| Método | URI | Nome | Parâmetros | Resposta |
| --- | --- | --- | --- | --- |
| GET | `/buscacolaboradores` | `buscacolaboradores` | — | View inicial de busca: `colaboradores.index`. |
| POST | `/retornobuscacolaboradores` | `retornobuscacolaboradores` | `valor` no corpo | View de busca preenchida. |
| GET | `/colaboradores/search` | — | `q` na query string | JSON com até 10 colaboradores ativos. |
| GET | `/relatorio-colaboradores` | `colaboradores.relatorio` | Filtros opcionais na query string | View `colaboradores.relatorio`. |
| GET | `/relatorio-colaboradores/excel` | `colaboradores.relatorio.excel` | Filtros opcionais na query string | Download `.xls` em streaming. |

### Rotas declaradas sem implementação no controller

As rotas abaixo existem em `routes/web.php`, mas os métodos correspondentes não existem no `ColaboradoresController` analisado. A chamada delas resulta em erro de ação inexistente e não deve ser considerada parte funcional do módulo até a implementação ser restaurada.

| Método | URI | Nome | Método ausente |
| --- | --- | --- | --- |
| GET | `/apagardentista/{id_colab}/{id_unidade}` | `apagardentista` | `apagardentista()` |
| GET | `/reativardentista/{id_colab}/{id_unidade}` | `reativardentista` | `reativardentista()` |
| GET | `/formulariotransferencia/{id_colab}/{id_unidade}` | `formulariotransferencia` | `formulariotransferencia()` |
| POST | `/gravartransferencia/{id}` | `gravartransferencia` | `gravartransferencia()` |
| DELETE | Recursos `/colaboradores` e `/odontologia` | `*.destroy` | `destroy()` |

## 4. Estrutura de dados

### Modelo `Colaboradores`

| Item | Configuração |
| --- | --- |
| Tabela | `colaboradores` |
| Chave primária | `id_colab` |
| Incremental | Sim |
| Timestamps | Sim (`created_at`, `updated_at`) |
| Casts | `ativo` como booleano; `datanasc` como data |

Campos liberados para atribuição em massa:

```php
[
    'id_colab', 'nome', 'id_unidade_exercicio', 'ativo', 'codigo',
    'id_situacao', 'cpf', 'rg', 'cartao_sus', 'nr_conselho',
    'datanasc', 'endereco', 'complemento', 'bairro', 'cep', 'telefone',
    'id_profissioao', 'idcbo', 'created_by', 'updated_by',
]
```

As migrations disponíveis apenas complementam uma tabela já existente: adicionam `created_at`, `updated_at`, `created_by` e `updated_by`, com FKs opcionais para `usuarios.id`; e removem a coluna `titulo`. Não há migration de criação da tabela neste repositório, logo não é possível afirmar todas as restrições e tipos de colunas apenas pelo código atual.

### Relacionamentos declarados

| Método | Tipo | Destino | Observação |
| --- | --- | --- | --- |
| `unidade()` | `belongsTo` | `Unidade` | Chave local `id_unidade_exercicio`; a chave primária de `unidades` é `idunidade`. |
| `cbo()` | `belongsTo` | `Cbo` | Declarado com chave `descricao`, embora o controller relacione CBO por `colaboradores.codigo = cbo.codigo`. É uma inconsistência a revisar. |

### Dados auxiliares consultados

- Unidades elegíveis para formulários: `apagado = 0` e `os = 'cejam'`.
- CBOs: ordenados por `descricao` crescente.
- Usuário do sistema associado: primeiro `usuarios` cujo `id_colab` corresponde ao colaborador atualizado.

## 5. Regras de negócio e métodos

### `create()`

1. Carrega unidades não apagadas da OS `cejam`.
2. Carrega todos os CBOs ordenados por descrição.
3. Renderiza `colaboradores.create` com `unidades` e `cbos`.

### `store(Request $request)`

1. Remove caracteres não numéricos do CPF antes da validação.
2. Valida os campos obrigatórios e a unicidade do CPF.
3. Cria o colaborador, normalizando CPF, telefone e CEP para somente dígitos.
4. Grava `created_by` e `updated_by` com `Auth::id()`.
5. Dispara `AniversariantesAtualizados` para a unidade de exercício.
6. Redireciona para a tela de busca com mensagem de sucesso.

#### Regras de validação no cadastro

| Campo | Regra |
| --- | --- |
| `nome` | Obrigatório, string, máximo de 255 caracteres. |
| `ativo` | Obrigatório, booleano. |
| `id_unidade_exercicio` | Obrigatório; não há regra `exists`. |
| `cpf` | Opcional, exatamente 11 dígitos, único em `colaboradores.cpf`. |

`cartao_sus`, `codigo`, `nr_conselho`, `datanasc`, telefone, CEP e endereço são persistidos, mas não recebem validações explícitas no cadastro.

### `edit($id)` e `show($id)`

Ambos recuperam o colaborador por `findOrFail($id)`, produzindo resposta 404 quando inexistente. `edit()` carrega ainda unidades e CBOs; `show()` entrega somente o colaborador à view.

### `update(Request $request, $id_colab)`

1. Busca o colaborador; retorna 404 se não existir.
2. Guarda a unidade anterior para atualização dos widgets.
3. Normaliza CPF e valida os dados, ignorando o próprio `id_colab` na regra de unicidade.
4. Atualiza os campos do colaborador, normalizando CPF, telefone e CEP; transforma `datanasc` em `Y-m-d` quando informada e atualiza `updated_by`.
5. Localiza a primeira conta `User` vinculada por `id_colab`.
6. Caso exista, atualiza a conta com unidade de exercício, nome e CPF como login.
7. Se a conta vinculada está ativa e mudou de unidade, recalcula e publica os totais de usuários ativos para a unidade anterior e para a nova.
8. Se o colaborador editado é o usuário autenticado, atualiza `session()` e `Auth::setUser()` para refletir nome, login e unidade sem novo login.
9. Publica atualização de aniversariantes para as unidades anterior e nova, sem duplicação.
10. Redireciona para a busca com mensagem de sucesso.

Validações adicionais da edição:

| Campo | Regra |
| --- | --- |
| `cartao_sus` | Opcional, string, máximo de 30 caracteres. |
| `codigo` | Opcional, string, máximo de 20 caracteres. |
| `nr_conselho` | Opcional, string, máximo de 50 caracteres. |
| `datanasc` | Opcional, data válida. |
| `telefone` | Opcional, string, máximo de 20 caracteres. |
| `cep` | Opcional, string, máximo de 10 caracteres. |
| `endereco`, `bairro` | Opcionais, string, máximo de 255 caracteres. |

### `retornobuscacolaboradores(Request $request)`

Pesquisa o valor do corpo `valor` usando join com unidades e CBOs. A estratégia é definida pelo conteúdo:

| Condição | Coluna consultada |
| --- | --- |
| Apenas números e mais de 11 caracteres | `cartao_sus` (CNS) |
| Apenas números e até 11 caracteres | `cpf` |
| Demais casos | `nome` |

As comparações usam `ILIKE`; portanto, a implementação pressupõe banco compatível com esse operador, como PostgreSQL. O resultado é renderizado na view, não retornado em JSON.

### `search(Request $request)`

É o endpoint assíncrono usado pelos formulários de usuários. Lê `q`; se vazio, responde `[]`. Caso contrário, junta CBO por código, filtra colaboradores ativos, pesquisa nome (`ILIKE`) ou CPF (`LIKE`) e limita a 10 itens.

### `relatorio()` e `relatorioExcel()`

Montam a mesma consulta base com joins de unidade e CBO e aplicam os filtros opcionais abaixo. `relatorio()` retorna a view com os filtros disponíveis; `relatorioExcel()` gera tabela HTML enviada com MIME Excel e nome datado.

| Query parameter | Efeito |
| --- | --- |
| `id_unidade_exercicio` | Filtra a unidade. |
| `codigo` | Filtra o código CBO. |
| `ativo` | Filtra por ativo (`1`) ou inativo (`0`). |
| `cpf` | Remove máscara e aplica busca parcial no CPF. |

### Eventos em tempo real

`AniversariantesAtualizados` implementa `ShouldBroadcastNow` e publica em:

```text
private-aniversariantes.unidade.{idunidade}
private-aniversariantes.consolidado
```

Nome recebido pelo Echo: `aniversariantes.atualizados`. Payload:

```json
{ "idunidade": 12 }
```

`UsuariosAtivosAtualizados` também é imediato e publica em:

```text
private-usuarios.ativos.unidade.{idunidade}
private-usuarios.ativos.consolidado
```

Nome recebido pelo Echo: `usuarios.ativos.atualizados`. Payload:

```json
{
  "idunidade": 12,
  "total_unidade": 11,
  "total_consolidado": 87,
  "unidades": [
    { "idunidade": 12, "nome": "Unidade Exemplo", "total": 11 }
  ]
}
```

## 6. Contratos e exemplos de uso

### Criar colaborador

As rotas são web e normalmente recebem `application/x-www-form-urlencoded` ou `multipart/form-data`, junto ao cookie de sessão e token CSRF. O JSON abaixo representa o corpo lógico aceito pelo controller.

```json
{
  "nome": "Maria da Silva",
  "ativo": true,
  "id_unidade_exercicio": 12,
  "cpf": "123.456.789-09",
  "cartao_sus": "898001234567890",
  "codigo": "223505",
  "nr_conselho": "COREN-SP 123456",
  "datanasc": "1990-05-20",
  "telefone": "(11) 99999-0000",
  "cep": "01001-000",
  "endereco": "Praça da Sé, 1",
  "bairro": "Sé"
}
```

Resposta de sucesso: redirect `302` para a rota `buscacolaboradores`, com flash `success: "Colaborador cadastrado!"`.

Exemplo de erro de validação (`422`) em uma requisição que aceite JSON:

```json
{
  "message": "The cpf field must be 11 digits.",
  "errors": {
    "cpf": ["O CPF deve conter exatamente 11 números."]
  }
}
```

Em uma submissão HTML convencional, o Laravel redireciona de volta com a `MessageBag` de erros e mantém a entrada na sessão.

### Busca rápida

```bash
curl -G 'https://app.exemplo.local/colaboradores/search' \
  --data-urlencode 'q=maria' \
  -H 'Accept: application/json' \
  -b 'laravel_session=SESSAO_AUTENTICADA'
```

Resposta `200 OK`:

```json
[
  {
    "id_colab": 481,
    "nome": "Maria da Silva",
    "cpf": "12345678909",
    "id_unidade_exercicio": 12,
    "codigo": "223505",
    "cbo_descricao": "Enfermeiro"
  }
]
```

Sem o parâmetro `q` ou com valor vazio, a resposta é `200 OK` com array vazio:

```json
[]
```

O endpoint não valida um tamanho mínimo de `q`; esse limite de três caracteres é uma regra da interface dos formulários de usuários, e não do backend.

### Relatório exportável

```bash
curl -G 'https://app.exemplo.local/relatorio-colaboradores/excel' \
  --data-urlencode 'id_unidade_exercicio=12' \
  --data-urlencode 'ativo=1' \
  -b 'laravel_session=SESSAO_AUTENTICADA' \
  -o relatorio_colaboradores.xls
```

A resposta é download com `Content-Type: application/vnd.ms-excel; charset=UTF-8`, cujo conteúdo é uma tabela HTML compatível com Excel.

### Recurso inexistente

`edit()` e `update()` usam `findOrFail()`. Para um identificador ausente, o Laravel produz `404 Not Found`; o formato será página HTML ou JSON conforme o cabeçalho `Accept` da requisição.

## 7. Pontos de atenção técnicos

1. `index()` está vazio. A rota `colaboradores.index` não é uma listagem funcional; o fluxo ativo usa `buscacolaboradores`.
2. `destroy()` e quatro métodos de rotas legadas estão ausentes, embora as rotas estejam registradas.
3. A relação `cbo()` no model usa `descricao` como chave, mas as consultas do controller usam `codigo`; isso pode produzir relacionamento incorreto quando usado por Eloquent.
4. A busca JSON não retorna `email`. Caso seja usada pelo cadastro de usuários, a interface deve tratar e-mail como ausente ou o endpoint deve ser expandido se essa coluna existir na tabela.
5. `id_unidade_exercicio` é obrigatório, mas não tem validação `exists:unidades,idunidade`; a integridade depende da base ou da interface.
6. Há dois resources para o mesmo controller (`colaboradores` e `odontologia`). Eles multiplicam endpoints com a mesma regra de negócio e exigem manutenção coordenada.

