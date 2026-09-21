# Módulo de Usuários

## Objetivo

O módulo administra as contas de acesso da aplicação. Ele permite cadastrar e editar usuários, associá-los a colaboradores e unidades, atribuir cargos e liberar visões de dashboard. Também permite exportar a relação cadastrada e trata a troca obrigatória de senha.

## Acesso

As telas do CRUD estão no grupo de rotas `super-admin` e exigem autenticação e o cargo `super-admin`:

| Ação | Método e URL | Nome da rota |
| --- | --- | --- |
| Listar usuários | `GET /super-admin/users` | `users.index` |
| Exibir formulário de cadastro | `GET /super-admin/users/create` | `users.create` |
| Criar usuário | `POST /super-admin/users` | `users.store` |
| Exibir formulário de edição | `GET /super-admin/users/{user}/edit` | `users.edit` |
| Atualizar usuário | `PUT/PATCH /super-admin/users/{user}` | `users.update` |

O resource também declara as rotas padrão `show` e `destroy`, porém o `UserController` não possui métodos `show()` ou `destroy()` e a interface não oferece essas ações. Portanto, este módulo não disponibiliza visualização individual nem exclusão de usuário.

As funcionalidades complementares são:

| Funcionalidade | Método e URL | Controle de acesso |
| --- | --- | --- |
| Exportar planilha | `GET /users/exportar/excel` | Usuário autenticado |
| Exibir troca obrigatória de senha | `GET /senha-obrigatoria` | Usuário autenticado |
| Confirmar troca obrigatória de senha | `POST /senha-obrigatoria` | Usuário autenticado |

## Fluxo de cadastro

1. O administrador pesquisa um colaborador pelo nome ou CPF, informando pelo menos três caracteres.
2. Ao selecionar um resultado, a tela preenche o identificador do colaborador, nome, CPF como login, e-mail e unidade de exercício. Nome e login permanecem somente para leitura.
3. O administrador informa e confirma uma senha, seleciona os cargos e, opcionalmente, as visões de dashboard.
4. O sistema cria o registro em `usuarios`, armazena a senha de forma protegida, marca `senha_padrao` como verdadeira e sincroniza cargos e dashboards.

No cadastro, a unidade também é preenchida a partir do colaborador e exibida em uma lista desabilitada; o valor enviado é mantido no campo oculto `idunidade`.

## Campos e validações

### Cadastro

| Campo | Obrigatório | Regra |
| --- | --- | --- |
| Nome | Sim | Texto com até 255 caracteres |
| Login | Sim | Texto com até 255 caracteres e único em `usuarios.login` |
| E-mail | Não | E-mail válido, com até 255 caracteres |
| Colaborador (`id_colab`) | Sim | Deve existir em `colaboradores.id_colab` |
| Senha | Sim | Mínimo de 8 caracteres e confirmação igual |
| Unidade (`idunidade`) | Sim | Deve existir em `unidades.idunidade` |
| Cargos | Não | Lista de IDs existentes em `roles` |
| Dashboards | Não | Lista de IDs existentes em `dashboards` |

Quando o login já existir, a mensagem retornada é: “Este login já está em uso. Escolha outro.”

### Edição

Nome e unidade continuam obrigatórios. E-mail, colaborador, senha, cargos e dashboards são opcionais. A senha só é alterada quando preenchida, devendo ter ao menos 8 caracteres e confirmação correspondente. O login é aceito como opcional pela validação, embora a tela o envie como campo somente para leitura.

Ao salvar a edição:

- o status é ativo quando a chave `ativo` foi enviada; caso contrário, é inativo;
- a atribuição de cargos é substituída integralmente pela seleção atual;
- a atribuição de dashboards também é substituída integralmente;
- se houver nova senha, ela é protegida e `senha_padrao` volta a ser `true`, obrigando a troca no próximo acesso.

## Cargos, dashboards e relacionamentos

O modelo `App\Models\User` usa a tabela `usuarios` e o trait `HasRoles` do pacote Spatie Permission.

| Relacionamento | Tipo | Chaves/tabela |
| --- | --- | --- |
| Unidade | Pertence a uma | `usuarios.idunidade` → `unidades.idunidade` |
| Colaborador | Pertence a um | `usuarios.id_colab` → `colaboradores.id_colab` |
| Cargos | Muitos para muitos | Gerenciado pelo Spatie Permission |
| Dashboards | Muitos para muitos | Pivot `dashboard_usuario` (`usuario_id`, `dashboard_id`) |

Somente unidades com `apagado = 0` e `os = cejam` são disponibilizadas nos formulários. Apenas dashboards ativos são exibidos, ordenados por módulo e ordem.

Sem dashboards selecionados, o usuário fica sem visões liberadas: a relação na tabela pivot é sincronizada como vazia.

## Listagem e exportação

A listagem carrega antecipadamente unidade, cargos, colaborador e dashboards, é ordenada por nome e apresenta foto (ou avatar padrão), login, e-mail, unidade, cargos, painéis, status e colaborador. A tabela usa DataTables, com paginação inicial de 10 linhas, pesquisa e ordenação por nome.

A exportação gera download de um arquivo `.xls` com data e hora no nome (`usuarios_AAAA-MM-DD_HH-MM-SS.xls`). A planilha contém nome, login/CPF, e-mail, unidade, cargos, painéis, status e colaborador.

## Troca obrigatória de senha

A nova conta é criada com `senha_padrao = true`. Na edição, uma redefinição de senha também ativa essa marcação. No fluxo de troca obrigatória, o usuário autenticado informa e confirma uma nova senha com pelo menos 8 caracteres. O sistema então:

1. Atualiza a senha de forma protegida;
2. Define `senha_padrao` como `false`;
3. Registra `password_updated_at`;
4. Encerra a sessão e redireciona para o login.

## Perfil

Além do CRUD administrativo, o controller possui ações para perfil. Elas atualizam nome, login, e-mail, e-mail para cópia e, se fornecida, a senha. Também aceitam uma foto: o arquivo anterior no disco público é removido quando existe e o novo é gravado em `storage/app/public/usuarios/perfil`.

## Busca de colaboradores

O `UserController` possui o método `search()`, que retorna até 10 colaboradores ativos por nome ou CPF e inclui dados de CBO. Contudo, os formulários de criação e edição atualmente consultam `GET /colaboradores/search`, associado a `ColaboradoresController::search`. Essa rota é a efetivamente utilizada pela interface e deve continuar retornando, no mínimo, `id_colab`, `nome`, `cpf`, `email` e `id_unidade_exercicio`.

## Arquivos envolvidos

| Responsabilidade | Arquivo |
| --- | --- |
| Regras, persistência, exportação e fluxos de senha | `app/Http/Controllers/Admin/UserController.php` |
| Modelo, atributos e relacionamentos | `app/Models/User.php` |
| Cadastro | `resources/views/admin/users/create.blade.php` |
| Edição | `resources/views/admin/users/edit.blade.php` |
| Listagem | `resources/views/admin/users/index.blade.php` |
| Rotas | `routes/web.php` |

