---
name: test-fix-workflow
description: "Use para corrigir a primeira falha do composer test:ci com validacao e commits por escopo."
user-invocable: true
---

# Test Fix Workflow (Token-Efficient)

## Quando usar

- Corrigir a primeira falha observavel da suite.
- Seguir Red → Green → Refactor com validacao final.
- Nao usar se `composer test:ci` estiver verde.

## Objetivo

Corrigir a primeira falha com mudanca minima, validar (`lint` + `test:ci`) e commitar por escopo (`src` separado de `tests`).

## Entradas

- Suite: `composer test:ci`
- Validacao: `composer lint` + `composer test:ci`
- Commit: conventional commits (`feat|fix|refactor|test`)

## Regras-chave

- Priorizar primeira falha; nao abrir multiplas hipoteses por ciclo.
- Nao ampliar escopo.
- Se falha vem de expectativa valida de teste, corrigir `src/` antes de alterar teste.
- Se usuario pedir para nao alterar teste, reverta teste e continue apenas em `src/`.
- Se `lint --fix` tocar arquivos fora do escopo, reverta o excedente antes de commitar.

## Fluxo curto

### 1) Diagnosticar

1. Rodar `composer test:ci`.
2. Capturar primeira falha (`arquivo:linha`, mensagem, classe/metodo).

### 2) Planejar

- Falha inicial
- Causa raiz
- Hipotese minima
- Risco
- Validacao esperada

### 3) Implementar

- Aplicar apenas a mudanca necessaria.
- Seguir AGENTS.md (clareza, tipos, SRP, guard clauses).

### 4) Validar

1. `composer lint` (ou `composer lint:fix` e repetir).
2. `composer test:ci`.
3. Se falha nova surgir: novo ciclo com a nova primeira falha.

### 5) Commits atomicos

- Commit `src/` com `feat|fix|refactor` (se houver).
- Commit `tests/` com `test` (se houver).
- Nunca misturar `src` e `tests` no mesmo commit.

## Casos especiais

- Suite verde: encerrar skill (sem mudancas).
- Pre-commit bloqueado: corrigir causa, revalidar, recommitar.
- Teste des-skipado falhando: corrigir `src` primeiro; re-skipar apenas com justificativa e acordo.

## Checklist final

- [ ] `composer lint` passou
- [ ] `composer test:ci` passou
- [ ] Commits por escopo (`src`/`tests`)
- [ ] Sem mudancas fora da primeira falha/ciclo

## Saida obrigatoria

```text
## Resultado

Falha inicial:
- <arquivo:linha>
- <mensagem>

Causa raiz:
- <resumo>

Correcao:
- <mudanca minima aplicada>

Validacao:
- composer lint: PASS/FAIL
- composer test:ci: PASS/FAIL

Commits:
- <hash> <mensagem>
- <hash> <mensagem>
```

## Referencias

- [AGENTS.md](../../../AGENTS.md)
- [ADR-0002](../../../docs/history/adr/ADR-0002-fluxo-assistido-correcao-testes.md)
