---
name: atomic-commit-workflow
description: "Use para gerar commits atomicos por timeline de alteracoes, com conventional commits e validacao minima."
user-invocable: true
---

# Atomic Commit Workflow (Token-Efficient)

## Quando usar

- Organizar alteracoes locais em commits pequenos e rastreaveis.
- Aplicar padrao commitlint com escopo por modulo.
- Separar `src/` e `tests/` em commits diferentes.

## Objetivo

Gerar commits atomicos por ordem logica de alteracao: primeiro codigo principal, depois suite de testes relacionada.

## Entradas

- Diff local (`git status --porcelain` + `git diff --name-only`).
- Validacao: `composer lint` (ou `composer lint:fix`) e `composer test:ci`.
- Padrao de commit: `type(scope): short description in english`.

## Regras-chave

- Nao ampliar escopo; apenas arquivos alterados no contexto atual.
- Um objetivo por commit (feat/fix/refactor/chore/docs).
- `src/` vem antes de `tests/`.
- Mudancas de teste devem usar `test(scope): ...`.
- Nunca misturar `src` e `tests` no mesmo commit.
- Escopo deve refletir caminho dominante (ex.: `Domain/Invoices`, `Infra/Http`).

## Fluxo curto

### 1) Mapear

1. Listar arquivos alterados.
2. Agrupar por modulo e intencao.
3. Marcar pares `src` -> `tests`.

### 2) Ordenar

1. Commits de producao primeiro (`feat|fix|refactor|chore|docs`).
2. Commits de teste depois (`test`), no mesmo scope.

### 3) Validar

1. Rodar `composer lint`.
2. Se falhar: `composer lint:fix` e repetir `composer lint`.
3. Rodar `composer test:ci`.
4. Se `test:ci` falhar: usar `/test-fix-workflow`.

### 4) Commitar

1. Staging seletivo por grupo atomico.
2. Mensagem em ingles no formato:
   - `feat(Domain/Invoices): add invoice validation rule`
   - `refactor(Infra/Http): simplify request mapper`
   - `test(Domain/Invoices): cover invoice validation rule`

## Checklist final

- [ ] `composer lint` passou
- [ ] `composer test:ci` passou (ou ciclo via `/test-fix-workflow` concluido)
- [ ] Commits atomicos por intencao
- [ ] `src` commitado antes de `tests`
- [ ] Mensagens no padrao commitlint

## Saida obrigatoria

```text
## Resultado

Plano executado:
- <ordem dos commits e grupos>

Validacao:
- composer lint: PASS/FAIL
- composer test:ci: PASS/FAIL
- test-fix-workflow: USED/NOT USED

Commits:
- <hash> <mensagem>
- <hash> <mensagem>
```

## Referencias

- [AGENTS.md](../../../AGENTS.md)
- Skill de fallback: [test-fix-workflow](../test-fix-workflow/SKILL.md)
