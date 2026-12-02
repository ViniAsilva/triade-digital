# Guia de Contribuição — Tríade Digital

## 1. Objetivo

Este documento estabelece orientações para organização e contribuição no desenvolvimento do projeto Tríade Digital.

## 2. Organização do trabalho

As atividades devem ser planejadas e acompanhadas por meio do quadro Kanban no Trello.

As histórias de usuário são organizadas em Sprints com duração de duas semanas.

## 3. Estratégia de branches (GitFlow)

O projeto utilizará uma estratégia baseada no GitFlow.

- **main:** contém as versões estáveis do projeto.
- **develop:** reúne as funcionalidades em desenvolvimento.
- **feature:** branches utilizadas para desenvolver novas funcionalidades.
- **release:** branches utilizadas para preparar novas versões.
- **hotfix:** branches utilizadas para corrigir problemas urgentes em versões publicadas.

## 4. Padrão de nomenclatura

As branches de funcionalidades devem seguir o padrão:

`feature/nome-da-funcionalidade`

Exemplo:

`feature/login-usuario`

Correções devem utilizar:

`hotfix/descricao-da-correcao`

## 5. Commits

As mensagens de commit devem ser objetivas e indicar a alteração realizada.

Exemplos:

- `feat: adiciona tela de login`
- `fix: corrige erro de autenticação`
- `docs: atualiza documentação`

## 6. Envio de alterações

As alterações devem ser enviadas por meio de Pull Requests para a branch `develop`.

Antes da integração, o código deve ser revisado e testado.

## 7. Boas práticas

- Manter o código organizado.
- Evitar alterações diretamente na branch `main`.
- Utilizar nomes claros para arquivos e branches.
- Documentar funcionalidades relevantes.
- Comunicar problemas e alterações à equipe.
