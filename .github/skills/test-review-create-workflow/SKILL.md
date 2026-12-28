---
name: test-review-create-workflow
description: "Use quando precisar revisar ou criar testes no padrao do projeto, com foco em legibilidade, cobertura util e commits atomicos."
user-invocable: true
---

# Test Review/Create Workflow

## Quando usar

- Revisar legibilidade de testes existentes.
- Criar/expandir suite no padrao do projeto.
- Reduzir redundancia entre testes.
- Fechar lacunas de coverage no escopo solicitado.

## Objetivo

Executar um fluxo enxuto para:

1. melhorar clareza;
2. cobrir comportamento real;
3. evitar sobreposicao;
4. validar com comandos oficiais;
5. entregar commits atomicos.

## Entradas minimas

- Arquivo(s) alvo de teste em `tests/`.
- Classe(s) alvo em `src/`.
- Validacao: `composer lint` e `composer test:ci`.
- Coverage (quando pedido): Pest + Xdebug no escopo alvo.

## Principios

- Mudanca minima, segura e testada.
- Nomes/descricoes claras.
- Sem aumento de escopo.
- Cobrir comportamento, nao detalhe trivial.
- Um objetivo por commit.
- Evitar classe anonima dentro de teste; preferir mock/double reutilizavel em `tests/Doubles`.

## Fluxo (com gate por fase)

### Fase 1 — Mapear

1. Ler teste(s) e classe(s) alvo.
2. Listar:
   - descricoes ambiguas;
   - redundancias;
   - lacunas (`arquivo:linha`).

- [ ] Gate: mapeamento concluido.

### Fase 2 — Legibilidade

1. Padronizar nomes de testes.
2. Renomear variaveis ambiguas (ex.: `$sut` em reflexao/resultado).
3. Encadear assercoes relacionadas (`->and(...)`) quando reduzir ruido.

- [ ] Gate: clareza melhorou sem alterar comportamento.

### Fase 3 — Redundancia

1. Manter 1 objetivo principal por teste.
2. Remover apenas sobreposicao real.
3. Preservar edge cases de negocio.

- [ ] Gate: sem perda de cobertura util.

### Fase 4 — Criar/expandir testes

1. Cobrir comportamento publico primeiro.
2. Cobrir excecoes com mensagem exata quando fizer parte do contrato.
3. Branch privado: aceitar uncovered ou usar Reflection (somente com ganho real).
4. Nao declarar classes dentro de `test(...)`; extrair para `tests/Doubles` ou usar mock.

- [ ] Gate: novos testes falhariam sem a mudanca.

### Fase 5 — Validar

1. `XDEBUG_MODE=off ./vendor/bin/pest <arquivos-de-teste>`
2. Coverage (se pedido): `XDEBUG_MODE=coverage ./vendor/bin/pest <arquivos-de-teste> --coverage`
3. `composer lint`
4. `composer test:ci`

- [ ] Gate: validacao concluida (ou justificativa explicita).

### Fase 6 — Commit atomico

1. Separar por intencao/escopo.
2. Mensagem em ingles com conventional commit (ex.: `test(xml): ...`).
3. Nao misturar mudancas nao relacionadas.

- [ ] Gate: commits rastreaveis por objetivo unico.

## Checklist final

- [ ] Testes com descricoes claras e consistentes.
- [ ] Sem redundancia relevante de objetivo entre suites.
- [ ] Coverage do escopo alvo confirmado (quando solicitado).
- [ ] `composer lint` e `composer test:ci` aprovados (ou justificativa explicita).
- [ ] Commits atomicos com mensagem em ingles.

## Template de saida final (obrigatorio)

```text
## Result

### Scope
- Tests: <paths>
- Source: <paths>

### Changes
- <what changed>

### Redundancy
- Removed/kept: <test> — <reason>

### Coverage (if requested)
- <file>: <percent>

### Validation
- <command>: PASS/FAIL

### Commits
- <hash> <message>

### Notes
- <none or open items>
```

## Bloqueios

- Nao concluir sem Fase 5.
- Nao concluir sem template final.
- Nao concluir com testes quebrados no escopo alterado.

## Referencias

- [AGENTS.md](../../../AGENTS.md)
- Skill base do projeto: [test-fix-workflow](../test-fix-workflow/SKILL.md)
