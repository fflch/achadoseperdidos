# Manual de uso — Achados e Perdidos

Este manual orienta o atendimento desde o registro do objeto até a entrega e a
emissão do comprovante. Os nomes, documentos, datas e contagens das imagens
esquemáticas são fictícios. A imagem da tela inicial foi capturada do ambiente
local de desenvolvimento.

## 1. Acesso ao sistema

1. Abra o endereço institucional fornecido pela FFLCH.
2. Na tela inicial, selecione **Entrar** ou **Entrar com Senha Única USP**.
3. Autentique-se com a Senha Única USP.
4. Se a conta não estiver autorizada, solicite ao responsável pelo sistema a
   inclusão do identificador institucional na lista de usuários autorizados.

![Tela inicial do sistema](./imagens/tela-inicial.png)

*Figura 1 — Tela pública de entrada e identidade visual FFLCH/USP.*

Após autenticar, o sistema apresenta as áreas disponíveis conforme as
permissões do usuário: **Dashboard**, **Itens**, **Estatísticas** e exportação.
O acesso é restrito a usuários autorizados; a autenticação, por si só, não
garante permissão operacional.

## 2. Dashboard

O dashboard resume a operação: total de itens, itens disponíveis, itens
entregues, achados do dia e gráficos de acompanhamento. Os cartões de resumo
levam à lista de itens com o filtro correspondente.

![Representação esquemática do dashboard](./imagens/tela-dashboard.svg)

*Figura 2 — Representação da tela Dashboard. Números e gráfico são ilustrativos.*

Use o dashboard para uma visão rápida. Para localizar um registro individual,
abra **Itens**.

## 3. Consultar e localizar itens

Na tela **Itens**, é possível:

- pesquisar pelo nome ou pela descrição;
- alternar entre **Todos**, **Disponíveis** e **Entregues**;
- navegar pelas páginas de resultados;
- identificar o status e a data do achado;
- usar as ações disponíveis em cada cartão.

![Representação esquemática da lista de itens](./imagens/tela-itens.svg)

*Figura 3 — Representação da lista e dos filtros. O conjunto de registros varia
conforme a base e as permissões.*

Itens **disponíveis** podem mostrar ações de entrega e edição. Itens **entregues**
podem mostrar a ação de reimpressão do comprovante. A edição e a exclusão
dependem da política de acesso do registro.

## 4. Registrar um item encontrado

1. Em **Itens**, selecione **Novo Item**.
2. Informe o nome e a descrição do objeto.
3. Confira a data em que foi encontrado. A data não pode estar no futuro.
4. Opcionalmente, adicione uma foto:
   - use a webcam, permita o acesso à câmera e capture a imagem; ou
   - selecione um arquivo de imagem.
5. Revise as informações e selecione **Salvar Item**.
6. Confirme a mensagem de sucesso e localize o cartão na lista.

Nome e descrição são obrigatórios. Registre características suficientes para
distinguir o objeto, mas não inclua dados pessoais desnecessários na descrição.

### Câmera e imagens

- O navegador pode exigir permissão explícita para usar a webcam.
- O acesso à câmera exige HTTPS ou `localhost`; em produção use o domínio HTTPS.
- Se a câmera não abrir, verifique a permissão do navegador e tente enviar um
  arquivo de imagem.
- Se a imagem não aparecer após salvar, confirme que o armazenamento público
  está configurado no ambiente e informe o suporte.

## 5. Registrar uma entrega

1. Localize o item e confira nome, descrição e status **Disponível**.
2. Selecione a ação **Entregar**.
3. Informe o nome da pessoa que retirou o item e o documento solicitado.
4. Confira os dados com a pessoa antes de confirmar.
5. Selecione **Confirmar Entrega**.
6. O sistema registra a entrega e abre o diálogo de impressão do comprovante.

![Representação esquemática do comprovante](./imagens/comprovante-exemplo.svg)

*Figura 4 — Exemplo esquemático do comprovante, preenchido apenas com dados
fictícios.*

O comprovante apresenta o item, a data do achado, a data/hora da entrega, o
nome e documento informados, espaço para assinatura e horário de impressão.
Confira o papel e os dados antes de entregar a via impressa.

### Reimprimir comprovante

1. Filtre a lista por **Entregues**.
2. Localize o item correto.
3. Selecione o ícone de impressão no cartão.

A reimpressão preserva a data/hora original da entrega; o horário de impressão
é atualizado. Se o diálogo não aparecer, verifique se o navegador bloqueou a
impressão automática e permita a impressão para o site.

### Configuração de impressão

- Selecione a impressora térmica configurada para bobina de 80 mm.
- Confira a pré-visualização, orientação e escala antes de imprimir.
- Desative cabeçalhos e rodapés adicionados pelo navegador, se estiverem
  sobrepondo o comprovante.
- Faça uma impressão de teste após alterações de driver, navegador ou papel.

## 6. Dashboard e estatísticas

A tela **Estatísticas** exibe indicadores agregados e tendências por período,
incluindo totais, pendências, eficiência e média mensal.

![Representação esquemática da tela de estatísticas](./imagens/tela-estatisticas.svg)

*Figura 5 — Representação da área de indicadores e relatório por período.*

Use os indicadores para acompanhamento agregado. Para conferir um objeto
específico, volte à lista de itens.

## 7. Exportação

Use a opção **Excel** ou **Exportar CSV** disponível no sistema para baixar os
registros. O arquivo contém informações operacionais, mas o documento do
receptor é mascarado na exportação. Trate o CSV como dado interno: armazene-o
somente em local autorizado e evite compartilhá-lo por canais públicos.

## 8. Permissões e proteção de dados

- Acesso à aplicação exige autenticação e autorização.
- Ações de edição e exclusão podem depender de quem cadastrou o item.
- O documento do receptor é informação pessoal; consulte-o somente para a
  finalidade de entrega e não o copie para descrições, mensagens ou capturas.
- Evite fotografar pessoas, documentos ou telas com dados pessoais.
- Não compartilhe imagens, CSVs, comprovantes ou credenciais fora dos canais
  autorizados pela FFLCH.
- A exclusão do registro é lógica; se um registro foi removido por engano,
  acione o suporte em vez de tentar recriá-lo com dados divergentes.

## 9. Problemas comuns

| Situação | O que verificar |
|---|---|
| Não consigo entrar | Verifique a Senha Única e se o usuário está autorizado. |
| Entrei, mas fui redirecionado para a página inicial | A conta pode não ter permissão; solicite revisão ao responsável. |
| Câmera indisponível | Permita a câmera e use HTTPS; como alternativa, envie um arquivo. |
| Imagem não carrega | Verifique a conexão, a disponibilidade do armazenamento e acione o suporte. |
| Impressão não abre | Verifique bloqueios do navegador e a impressora selecionada. |
| Comprovante antigo mostra data inesperada | Reabra pelo item entregue; a data de entrega deve ser a original, não a data de reimpressão. |
| Busca não encontra o objeto | Tente parte do nome ou descrição e confira o filtro de status. |

Ao pedir suporte, informe o horário aproximado, a tela e a mensagem de erro.
Não envie senhas, documentos completos ou capturas que revelem dados pessoais.

## 10. Referência das imagens

As figuras 2 a 5 são esquemáticas e usam dados fictícios, para permitir a
documentação sem copiar registros do banco local. A tela real pode variar em
quantidade de cartões, números e ações conforme as permissões e os dados
existentes.
