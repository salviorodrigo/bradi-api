# CHANGELOG

Registro de alteracoes relevantes do projeto.

Guia de uso: consulte `docs/history/README.md`.

## Formato

- Data: YYYY-MM-DD
- Tipo: Added | Changed | Fixed | Removed | Security | Docs | Process
- Escopo: area afetada (Domain, Infra, Tests, Build, etc.)
- Impacto: comportamento, compatibilidade e risco
- Evidencia: testes/comandos executados

---

## 2026-12-30

### Added

- Escopo: Domain/Invoices/NFe/v4_00, Tests
- Descricao: Adicionada a classe `Icms10` com validacao estrutural de tags (`RequiredTagsValidator` e `AllowedTagsValidator`) e sequencia declarada em `CHILD_ELEMENTS_ON_SEQUENCE`. As propriedades de filhos foram mantidas comentadas para implementacao posterior dos Value Objects correspondentes.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/Icms10.php`
  - `tests/Unit/Domain/Invoices/NFe/v4_00/Icms10Test.php`
- Impacto: o grupo `ICMS10` passa a existir no dominio e pode validar a presenca/permitidos das tags esperadas, sem hidratar filhos tipados nesta etapa.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/NFe/v4_00/Icms10Test.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsProdutoTest.php` (PASS: skipped), `composer lint` (PASS) e `composer test` (PASS).

### Changed

- Escopo: Domain/Invoices/NFe/v4_00
- Descricao: `IcmsProduto` passou a expor a propriedade publica opcional `ICMS10` tipada com `Icms10`.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/IcmsProduto.php`
- Impacto: o parse/hidratacao de `ICMS` passa a reconhecer explicitamente o grupo `ICMS10` na estrutura do elemento.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/NFe/v4_00/Icms10Test.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsProdutoTest.php` (PASS: skipped), `composer lint` (PASS) e `composer test` (PASS).

### Added

- Escopo: Domain/Invoices/NFe/v4_00, Tests
- Descricao: Adicionada a classe `Icms20` com validacao estrutural de tags (`RequiredTagsValidator` e `AllowedTagsValidator`) conforme obrigatoriedade de `orig`, `CST`, `modBC`, `pRedBC`, `vBC`, `pICMS` e `vICMS`, mantendo filhos como placeholders comentados nesta etapa.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/Icms20.php`
  - `tests/Unit/Domain/Invoices/NFe/v4_00/Icms20Test.php`
- Impacto: o grupo `ICMS20` passa a existir no dominio e valida presenca de tags obrigatorias, lista permitida e ausencia de texto/atributos no grupo.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/NFe/v4_00/Icms20Test.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsProdutoTest.php` (PASS: skipped), `composer lint` (PASS) e `composer test:ci` (PASS).

### Changed

- Escopo: Domain/Invoices/NFe/v4_00
- Descricao: `IcmsProduto` passou a expor a propriedade publica opcional `ICMS20` tipada com `Icms20`.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/IcmsProduto.php`
- Impacto: o parse/hidratacao de `ICMS` passa a reconhecer explicitamente o grupo `ICMS20` na estrutura do elemento.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/NFe/v4_00/Icms20Test.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsProdutoTest.php` (PASS: skipped), `composer lint` (PASS) e `composer test:ci` (PASS).

## 2026-12-29

### Added

- Escopo: Domain/Invoices/Validators, Tests
- Descricao: Adicionado `ExactlyOneTagValidator` para cenarios de grupo de escolha (XOR), onde exatamente uma tag entre opcoes permitidas deve existir.
- Arquivos:
  - `src/Domain/Invoices/Validators/ExactlyOneTagValidator.php`
  - `tests/Unit/Domain/Invoices/Validators/ExactlyOneTagValidatorTest.php`
- Impacto: permite validar grupos XML mutuamente exclusivos sem reutilizar validadores semanticos de "um ou mais".
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/Validators/ExactlyOneTagValidatorTest.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsTest.php` (PASS).

### Changed

- Escopo: Domain/Invoices/NFe/v4_00, Tests
- Descricao: `IcmsProduto` passou a validar o grupo `ICMS` como escolha entre opcoes de tributacao via `ExactlyOneTagValidator` + `AllowedTagsValidator`, com lista explicita de tags de ICMS suportadas pelo schema da NFe.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/IcmsProduto.php`
  - `tests/Unit/Domain/Invoices/NFe/v4_00/IcmsTest.php`
- Impacto: `ICMS` falha quando nao informa nenhum grupo, quando informa mais de um grupo ao mesmo tempo, ou quando inclui tag nao permitida.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/Validators/ExactlyOneTagValidatorTest.php tests/Unit/Domain/Invoices/NFe/v4_00/IcmsTest.php` (PASS).

## 2026-12-27

### Added

- Escopo: Domain/Invoices, Tests
- Descricao: `DFeElementCollection` ganhou o metodo final `remove(DFeElement $element)`. A remocao agora valida se a mesma instancia existe na colecao, remove e reindexa o array interno, executa o hook protegido abstrato `afterElementRemoval()` e sincroniza o XML fonte no mesmo fluxo.
- Arquivos:
  - `src/Domain/Invoices/Templates/DFeElementCollection.php`
  - `tests/Unit/Domain/Invoices/Templates/DFeElementCollectionTest.php`
- Impacto: padroniza a remocao de elementos em todas as colecoes DFe, evitando manipulacao manual da propriedade `collection` e garantindo sincronizacao consistente de XML apos remover itens.
- Evidencia: `composer lint` (PASS) e `composer test` (PASS: 2305 passed, 308 skipped).

### Added

- Escopo: Domain/Invoices/NFe/v4_00, Tests
- Descricao: `DetalhamentoItemCollection` passou a sobrescrever `afterElementRemoval()` para reenumerar os `nItem` remanescentes em sequencia (`1..N`) dentro do fluxo padrao de `remove()`.
- Arquivos:
  - `src/Domain/Invoices/NFe/v4_00/DetalhamentoItemCollection.php`
  - `tests/Unit/Domain/Invoices/NFe/v4_00/DetalhamentoItemCollectionTest.php`
- Impacto: ao remover um `det`, o XML permanece consistente com numeracao contigua de itens, sem lacunas de `nItem`.
- Evidencia: `./vendor/bin/pest tests/Unit/Domain/Invoices/Templates/DFeElementCollectionTest.php tests/Unit/Domain/Invoices/NFe/v4_00/DetalhamentoItemCollectionTest.php` (PASS: 28 testes, 52 assercoes), `composer lint` (PASS) e `composer test` (PASS).

## 2026-08-11

### Fixed

- Escopo: Domain/Common, Tests
- Descricao: `RequiredParamValidator::check()` e `NotNullValidator::check()` deixaram de despachar por `$this->{'isEmpty' . ucfirst(gettype($candidate))}()`. So existiam `isEmptyString()`, `isEmptyArray()` e `isEmptyObject()`, entao `gettype()` devolvendo `NULL`, `Integer`, `Double` ou `Boolean` montava nome de metodo inexistente e o `check()` lancava `Error` em vez de devolver `Result`. O despacho virou um `match (true)` explicito no novo metodo privado `isEmpty()`, com null tratado primeiro e escalar caindo no `default` como valor preenchido. Removidos tambem o `is_array()`/`is_object()` redundante dentro dos helpers ja tipados e o comentario final que listava os retornos de `gettype()` para sustentar o despacho dinamico.
- Arquivos:
  - `src/Domain/Common/Validators/RequiredParamValidator.php`
  - `src/Domain/Common/Validators/NotNullValidator.php`
  - `tests/Unit/Domain/Common/Validators/RequiredParamValidatorTest.php`
  - `tests/Unit/Domain/Common/Validators/NotNullValidatorTest.php`
- Impacto: `check()` volta a honrar o contrato de `Validator` (sempre devolve `Result`, nunca lanca). O caso mais grave era `(new RequiredParamValidator)->check(null)`, o uso principal do validador, que quebrava com `Error: Call to undefined method ...::isEmptyNULL()`; em `NotNullValidator` o null ja escapava pelo curto-circuito do `||`, mas os escalares nao. Escalar preenchido passa a ser sucesso, alinhado ao `'0'` que ja era aceito: `0`, `0.0` e `false` sao valores fornecidos, nao ausencia de valor. Nenhum comportamento previamente valido mudou - antes esses caminhos so produziam `Error`. Os ~40 ValueObjects de `Domain/Invoices/NFe/v4_00` que compoem `NotNullValidator` deixam de quebrar quando recebem int/float/bool. A duplicacao dos helpers entre as duas classes foi mantida como esta, por serem validadores independentes com mensagens proprias.
- Evidencia: testes de regressao para null e para escalares (`integer`, `zero_as_integer`, `float`, `zero_as_float`, `true`, `false`) nas duas suites; com as duas classes revertidas ao despacho dinamico, 13 desses testes falham com `Call to undefined method` (incluindo `isEmptyNULL()`). Suite completa com 2295 aprovados e 312 pulados (3200 assercoes) em `composer test` e `composer test:ci`. `composer lint` nao foi executado nesta rodada.

### Added

- Escopo: Domain/Xml, Domain/Invoices, Tests
- Descricao: `DFeElement` passa a respeitar a sequencia de tags declarada pela classe concreta em `CHILD_ELEMENTS_ON_SEQUENCE` e `CHILD_ATTRIBUTES_ON_SEQUENCE` (nomes de tag/atributo, no estilo de `RequiredTagsValidator`). Na saida, `sync()` ordena o `Element` de origem via o novo `Element::sort()`, fachada sobre `ElementList::sortByNames()` e `AttributeList::sortByNames()`. Na entrada, `validateRootTag()` recusa tags filhas fora de ordem via o novo `TagsSequenceValidator`, resolvendo o TODO que existia no metodo. A constante `CHILD_ELEMENTS__ON_SEQUENCE` foi renomeada (underscore duplo era typo, sem consumidor).
- Arquivos:
  - `src/Domain/Invoices/Validators/TagsSequenceValidator.php`
  - `tests/Unit/Domain/Invoices/Validators/TagsSequenceValidatorTest.php`
  - `src/Domain/Xml/ValueObjects/Element.php`
  - `src/Domain/Xml/ValueObjects/ElementList.php`
  - `src/Domain/Xml/ValueObjects/AttributeList.php`
  - `src/Domain/Invoices/Templates/DFeElement.php`
  - `tests/Unit/Domain/Xml/ValueObjects/ElementTest.php`
  - `tests/Doubles/Domain/Invoices/NFe/FakeDFeSequenceGroup.php`
  - `tests/Doubles/Domain/Invoices/NFe/FakeOtherDFeAttribute.php`
  - `tests/Unit/Domain/Xml/ValueObjects/ElementListTest.php`
  - `tests/Unit/Domain/Xml/ValueObjects/AttributeListTest.php`
  - `tests/Unit/Domain/Invoices/Templates/DFeElementTest.php`
- Impacto: o layout do DFe declara cada grupo como `xs:sequence`, entao a ordem das tags e parte do contrato com a SEFAZ. Antes, uma tag atribuida apos o parse (ex.: um `xFant` opcional) era anexada no fim e gerava XML fora de sequencia. Breaking change no parse: XML com tags fora de ordem passa a devolver `Result` de falha em vez de ser aceito. A ordenacao e estavel (irmas homonimas como `det` preservam a ordem de leitura) e tags fora da sequencia nao sao perdidas nem recusadas, apenas vao para o fim - rejeita-las e papel de `AllowedTagsValidator`. Atributos sao ordenados na saida, mas nao validados, por a ordem nao ser significativa no XML. Constante vazia (padrao) nao altera nada, e nenhuma classe NFe declara sequencia ainda.
- Evidencia: `composer test:ci` com 1786 aprovados (2246 assercoes) e `composer lint` sem apontamentos; com a ordenacao desativada, 4 dos 5 testes de `child sequence` falham (o quinto e a regressao de "sem sequencia declarada").

### Added

- Escopo: Tests/Domain
- Descricao: Criadas as suites unitarias dos 46 validadores que nao tinham nenhuma cobertura, e ampliada a de `IsUuidV7Validator`, que so exercia o caminho de sucesso. Cobrem `check()` em caminho feliz, limites e entradas invalidas (tipo errado, vazio, `null`), com assercao da mensagem de erro, que e o contrato exposto pela API. Padrao dos arquivos existentes: `describe(<Classe>)` -> `Should succeed if is declared` -> `describe('methods')` -> `describe('check()')`, com datasets nomeados em `->with([...])`; os datasets compartilhados de CPF/CNPJ sao reaproveitados pelo helper `datasets()`.
- Arquivos:
  - `tests/Unit/Domain/Common/Validators/` (16 arquivos)
  - `tests/Unit/Domain/Invoices/Validators/` (17 arquivos)
  - `tests/Unit/Domain/Invoices/NFe/Validators/` (13 arquivos)
  - `tests/Unit/Domain/Xml/Validators/MaxDFeCollectionSizeValidatorTest.php`
- Impacto: cobertura de validadores sai de 2 de 48 para 48 de 48. Nenhuma mudanca em `src/`: os testes descrevem o comportamento atual. Tres defeitos encontrados no processo ficaram deliberadamente fora dos testes, para nao consagrar comportamento errado: `RequiredParamValidator::check(null)` lanca `Error` (`isEmptyNULL` inexistente) em vez de devolver falha, `NotNullValidator`/`RequiredParamValidator` lancam `Error` para escalares como `int` e `bool`, e `IsCodigoNotaFiscalValidator` recusa cNF com zeros a esquerda (`00045678`) porque `validateType()` usa `IsNumericValidator` sem `allowLeadingZeros`, contrariando o proprio `validateStructure()`.
- Evidencia: `composer test:ci` com 2282 aprovados (3172 assercoes), sendo 496 novos, e `composer lint` sem apontamentos.

### Removed

- Escopo: Tests
- Descricao: Removido o double `FakeValidationService`, orfao desde `91558f1` (`refactor(ValidationService): remove interface implementation and adjust method signatures`) e sem nenhuma referencia no repositorio.
- Arquivos:
  - `tests/Doubles/Domain/Common/FakeValidationService.php`
- Impacto: nenhum em comportamento. O double sobrescrevia `addValidator()`, `verify()` e `reset()` para sempre devolver sucesso; manter uma implementacao alternativa de `ValidationService` sem consumidor so criava risco de ela divergir do contrato real sem ninguem perceber.
- Evidencia: `grep -rn FakeValidationService` sem ocorrencias fora do proprio arquivo; `composer test` com 2270 aprovados (3146 assercoes) apos a remocao.

### Removed

- Escopo: Build, Tests, Docs
- Descricao: Removida a dependencia `mockery/mockery` de `require-dev` (e a transitiva `hamcrest/hamcrest-php`), nunca usada por nenhum teste. A decisao de manter doubles manuais em `tests/Doubles/` foi formalizada em ADR-0003.
- Arquivos:
  - `composer.json`
  - `docs/history/adr/ADR-0003-doubles-manuais-sem-mockery.md`
  - `docs/history/DECISIONS.md`
- Impacto: nenhum em comportamento; a suite nunca chamou `Mockery::mock()`. Mockery nao seria utilizavel aqui mesmo se quisessemos: nao gera property hooks do PHP 8.4+, entao nao consegue implementar os protocolos do dominio (`XmlIterator` declara seis propriedades virtuais e o mock falha com fatal error de metodos abstratos), e nao sobrescreve constantes de classe nem propriedades tipadas, que sao o mecanismo pelo qual `DFeElement` descobre filhos via reflexao. Reintroduzir a biblioteca exige `composer require --dev mockery/mockery` e revisitar a ADR.
- Evidencia: `composer why mockery/mockery` apontava apenas o proprio projeto; `grep -rn Mockery` sem ocorrencias fora de `vendor/`; `composer test` com 2270 aprovados (3146 assercoes) apos a remocao.

## 2026-08-07

### Removed

- Escopo: Domain/Xml, Domain/Invoices
- Descricao: Removido o escape de XML (`htmlspecialchars`) de `Attribute::__toString()`, `Element::__toString()` e `DFeAttribute::initializeSourceAttribute()`. Valores de tag e de atributo passam a ser serializados verbatim; escapar/desescapar e responsabilidade dos sanitizadores da borda, nao regra de dominio.
- Arquivos:
  - `src/Domain/Xml/ValueObjects/Attribute.php`
  - `src/Domain/Xml/ValueObjects/Element.php`
  - `src/Domain/Invoices/Templates/DFeAttribute.php`
  - `tests/Unit/Domain/Xml/ValueObjects/AttributeTest.php`
  - `tests/Unit/Domain/Xml/ValueObjects/ElementTest.php`
  - `tests/Unit/Domain/Invoices/Templates/DFeElementTest.php`
- Impacto: corrige escape duplo em dois pontos. Em `DFeAttribute` o valor era escapado na montagem do `Attribute` e novamente na serializacao (`A&B` virava `A&amp;amp;B`); em `Element`/`Attribute` o valor vindo do parsing ja chegava escapado como no XML de origem e era escapado outra vez no round-trip (`A&amp;B` virava `A&amp;amp;B`). Breaking change para quem dependia do escape automatico: a partir daqui o valor cru precisa ser sanitizado antes de chegar ao dominio.
- Evidencia: round-trip `parse -> __toString` passou a devolver o XML de origem byte a byte (`<root ref="A&amp;B"><tag>5&lt;3</tag></root>`); suite completa com 1687 aprovados (2107 assercoes) e `composer lint` sem apontamentos.

### Changed

- Escopo: Tests/Domain
- Descricao: Reescrita e padronizacao das suites unitarias de `Element`, `Attribute`, `AttributeList` e `ElementList` (secoes `properties` e `methods`), com reposicao de cobertura do contrato publico atual, reforco dos cenarios de reconciliacao usados por `DFeElement::sync()` e ajustes pontuais de consistencia em testes/docblocks.
- Arquivos:
  - `tests/Unit/Domain/Xml/ValueObjects/ElementTest.php`
  - `tests/Unit/Domain/Xml/ValueObjects/AttributeTest.php`
  - `tests/Unit/Domain/Xml/ValueObjects/AttributeListTest.php`
  - `tests/Unit/Domain/Xml/ValueObjects/ElementListTest.php`
  - `src/Domain/Xml/ValueObjects/AttributeList.php`
  - `src/Domain/Xml/ValueObjects/ElementList.php`
- Impacto: reduz risco de regressao no pacote `Domain/Xml/ValueObjects`; em `src/`, apenas correcao de docblocks de `$records` (`@param` -> `@var`), sem mudanca de comportamento.
- Evidencia: suites atualizadas com aumento de cobertura (`ElementTest` 63, `AttributeTest` 27, `AttributeListTest` 21, `ElementListTest` 27), com `composer lint` e suite completa verdes.

## 2026-07-29

### Added

- Escopo: Tests/Infra
- Descricao: Criada a suite unitaria dedicada para `XmlStringIterator` cobrindo contrato publico (`loadFrom`, `get`, `list` e propriedades computadas), fluxos de erro com candidato nao carregado e cenarios de regressao para parsing textual de XML.
- Arquivos:
  - `tests/Unit/Infra/Parses/XmlStringIteratorTest.php`
- Impacto: aumenta cobertura de componente critico de parsing e reduz risco de regressao silenciosa em iteracao de tags, atributos e conteudo interno.
- Evidencia: execucao de `./vendor/bin/pest tests/Unit/Infra/Parses/XmlStringIteratorTest.php` com 20 testes aprovados.

### Fixed

- Escopo: Infra/Parses
- Descricao: Corrigidos dois bugs no `XmlStringIterator`: deteccao incorreta de tag autocontida quando havia `/` em valor de atributo e fechamento incorreto em tags aninhadas com mesmo nome; tambem ajustada verificacao de existencia de tag quando encontrada na posicao zero da string.
- Arquivos:
  - `src/Infra/Parses/XmlStringIterator.php`
- Impacto: melhora a robustez do parser para XMLs com atributos contendo caminho (`c:/...`) e para estruturas aninhadas homonimas, preservando compatibilidade da API publica.
- Evidencia: regressao validada pela suite de `XmlStringIterator` e pelo teste consumidor `./vendor/bin/pest tests/Unit/Domain/Xml/ValueObjects/ElementTest.php`.

## 2026-07-11

### Docs

- Escopo: Governanca/Projeto
- Descricao: Adicionados o arquivo de licenca do projeto e um historico dedicado para rastrear alteracoes de namespace raiz e convencoes relacionadas.
- Arquivos:
  - `LICENSE`
  - `docs/history/NAMESPACE_HISTORY.md`
- Impacto: melhora a conformidade documental do repositorio e cria rastreabilidade explicita para futuras migracoes de namespace.
- Evidencia: licenca alinhada ao `composer.json` (`GPL-3.0-only`) e baseline inicial do namespace `BradiApi\\` documentado no historico.

### Added

- Escopo: Governanca/Skills
- Descricao: Criada a skill invocavel `test-fix-workflow` em `.github/skills/` e exposto o slash command correspondente com acessos explicitos para leitura, edicao e validacao do fluxo de correcao da primeira falha.
- Arquivos:
  - `.github/skills/test-fix-workflow/SKILL.md`
  - `.github/prompts/test-fix-workflow.prompt.md`
- Impacto: padroniza a invocacao do fluxo assistido diretamente pelo chat e reduz falhas por falta de ferramentas disponiveis durante a execucao.
- Evidencia: validacao estrutural dos arquivos de customizacao e alinhamento ao ADR-0002.

### Changed

- Escopo: Governanca/Skills
- Descricao: Corrigida a configuracao do slash command `test-fix-workflow` para usar aliases de ferramentas suportados e um custom agent dedicado ao fluxo.
- Arquivos:
  - `.github/agents/test-fix-workflow.agent.md`
  - `.github/prompts/test-fix-workflow.prompt.md`
- Impacto: evita perda de acesso a leitura, edicao e execucao durante a invocacao do workflow pelo chat.
- Evidencia: configuracao alinhada a referencia oficial de prompts e agents para `tools: [read, edit, search, execute, todo]`.

### Docs

- Escopo: Governanca/Skills
- Descricao: Adicionado template operacional de skill para fluxo de correcao de testes com loop de validacao e commits segmentados por escopo.
- Arquivos:
  - `docs/skills/TEST_FIX_WORKFLOW_SKILL_TEMPLATE.md`
- Impacto: acelera reuso do processo em sessoes futuras e reduz variabilidade de execucao.
- Evidencia: template derivado de execucao validada e formalizada no ADR-0002.

### Process

- Escopo: Testes/Governanca
- Descricao: Formalizado fluxo assistido para correcao de testes com loop de validacao e commits segmentados por escopo (`src` e `tests`) no padrao conventional commits.
- Arquivos:
  - `docs/history/adr/ADR-0002-fluxo-assistido-correcao-testes.md`
  - `docs/history/DECISIONS.md`
- Impacto: aumenta previsibilidade do ciclo de correcao, melhora rastreabilidade de mudancas e prepara base para futura skill de automacao.
- Evidencia: execucao de referencia em 2026-07-11 com `composer lint` e `composer test:ci` verdes, e commits separados por escopo.

### Changed

- Escopo: Build
- Descricao: Devcontainer passou a refletir `.gitconfig` e chaves SSH do host dentro do container para manter identidade Git e autenticacao por SSH em pull/push/clone.
- Arquivos:
  - `.devcontainer/devcontainer.json`
  - `.devcontainer/setup-git-credentials.sh`
- Impacto: reduz setup manual apos rebuild e evita falhas de permissao do OpenSSH ao sincronizar as credenciais do host para o usuario remoto do container.
- Evidencia: validacao local prevista com `jq` no JSON do devcontainer e `bash -n` no script de sincronizacao.

### Process

- Escopo: Governanca
- Descricao: Adicionado check local de historico via script para validar mudanca relevante de codigo sem atualizacao de CHANGELOG/ADR.
- Arquivos:
  - `scripts/check-history.sh`
  - `composer.json`
  - `CONTRIBUTING.md`
  - `.github/workflows/quality-checks.yml`
- Impacto: reduz risco de merge sem rastreabilidade de historico e alinha validacao manual local ao gate de PR.
- Evidencia: `composer history:check`, pipeline de CI para `composer lint` e `composer test:ci` em PR/push.

## 2026-07-10

### Added

- Escopo: Governanca
- Descricao: Criados arquivos base de diretrizes e historico para trabalho com XP + agentes de IA.
- Arquivos:
  - `AGENTS.md`
  - `docs/PROJECT_GUIDELINES.md`
  - `docs/history/CHANGELOG.md`
  - `docs/history/DECISIONS.md`
  - `docs/history/adr/ADR-0000-template.md`
  - `docs/history/adr/ADR-0001-governanca-xp-agentes.md`
- Impacto: padroniza processo de desenvolvimento, decisao e rastreabilidade.
- Evidencia: definicao documental inicial (sem mudanca de runtime).
