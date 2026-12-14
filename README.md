# Achados e Perdidos

Sistema de registro e acompanhamento de itens encontrados na FFLCH-USP,
desenvolvido em Laravel e integrado ao tema institucional da FFLCH e à Senha
Única USP.

## O que o sistema faz

- Registra itens encontrados, descrição, data e imagem.
- Permite pesquisar, filtrar e acompanhar itens disponíveis ou entregues.
- Registra a pessoa que recebeu o item e emite comprovante de entrega.
- Apresenta dashboard, estatísticas e exportação de dados em CSV.
- Restringe o acesso a usuários autenticados e autorizados.

## Documentação

- [Manual de uso](docs/manual-de-uso.md): instruções detalhadas, imagens das
  telas e procedimentos de operação.
- [Guia rápido](docs/guia-rapido.md): fluxo essencial para o atendimento.
- [Infográfico do fluxo](docs/infografico.svg): visão resumida do ciclo do item.

As telas internas das imagens são representações esquemáticas com dados
fictícios; não expõem registros locais.

## Desenvolvimento local

### Requisitos

- Docker com Docker Compose.
- Acesso à rede para baixar as imagens Docker e dependências.

### Inicialização

1. Configure o nome local usado pelo simulador de Senha Única em
   `/etc/hosts`:

       127.0.0.1 auth.local

2. Crie a configuração local e suba os serviços:

       cp .env.example .env
       # Em .env, use APP_URL=http://localhost:8000
       docker compose up --build -d

3. Instale as dependências no volume do projeto, gere a chave e prepare o banco:

       docker compose exec achadoseperdidos composer install
       docker compose exec achadoseperdidos php artisan key:generate
       docker compose exec achadoseperdidos php artisan migrate
       docker compose exec achadoseperdidos php artisan storage:link

4. Acesse o sistema em <http://localhost:8000>. Para simular a autenticação,
   entre pelo botão **Entrar** e use o serviço de desenvolvimento:
   <http://auth.local:3141>. No formulário do simulador, informe como callback
   o endereço local do sistema terminado em `/callback`. O usuário de teste
   precisa estar autorizado na configuração local.

### Serviços do Compose

| Serviço | Endereço local | Uso |
|---|---|---|
| Aplicação | <http://localhost:8000> | Sistema |
| Senha Única fake | <http://auth.local:3141> | Somente desenvolvimento |
| phpMyAdmin | <http://localhost:8081> | Administração do MariaDB local |
| Mailpit | <http://localhost:8025> | Visualizar e-mails de desenvolvimento |
| Selenium | porta 7900 | Testes de navegador |

O Compose é destinado ao desenvolvimento. Não exponha os serviços auxiliares,
as credenciais padrão ou a Senha Única fake em produção.

### Testes

Execute a suíte no contêiner, que possui o driver de banco necessário:

    docker compose exec achadoseperdidos php artisan test --compact

## Publicação por tag

O processo de release documentado publica a imagem Docker no GitHub Container
Registry para a tag enviada. A ativação da produção segue a automação já
configurada no repositório/ambiente de produção; não publique `.env`, arquivos
de `storage` ou dados de usuários.

Antes de criar uma tag:

1. Confirme que as alterações aprovadas estão em um commit enviado ao branch de
   release.
2. Revise as variáveis e segredos no ambiente de produção, não em arquivos
   versionados.
3. Execute os testes e confirme o resultado do build no GitHub Actions.
4. Use a convenção de tag definida pelo repositório. Exemplo, se a versão for
   `1.2.0`:

       git tag 1.2.0
       git push origin 1.2.0

5. Aguarde a conclusão da publicação da imagem e da etapa de produção antes de
   anunciar a atualização.

O snapshot de trabalho usado para preparar esta documentação não contém a
pasta `.git` nem `.github/workflows`; portanto, não permite conferir o estado
do branch remoto, a configuração exata das Actions ou a tag a publicar. Faça a
revisão final no checkout Git conectado ao repositório antes de liberar.

## Proteção de dados no diretório de trabalho

- `.env` e variantes locais não devem ser versionados.
- Imagens de itens, sessões, caches e logs ficam em `storage` e não devem ser
  adicionados ao Git nem à imagem de release.
- `.gitignore` e `.dockerignore` excluem esses arquivos. Revise-os antes de
  alterar as regras.
