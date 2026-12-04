# Payments API

Este projeto foi desenvolvido como parte de um desafio técnico. A ideia foi criar uma API para gerenciar pagamentos, permitindo cadastrar, consultar, atualizar e excluir transações, além de integrar com o gateway Juntos Se Faz.

Durante o desenvolvimento, procurei manter o código organizado, separar as responsabilidades e trabalhar com boas práticas para facilitar a manutenção e futuras melhorias.

## Tecnologias utilizadas

- PHP 8.3
- Laravel 13
- PostgreSQL
- Docker e Docker Compose
- Swagger / OpenAPI
- PHPUnit

## O que a API faz?

Atualmente, a API permite:

- Cadastrar novos pagamentos.
- Listar os pagamentos cadastrados, com paginação.
- Consultar um pagamento pelo ID.
- Atualizar os dados de um pagamento.
- Excluir um pagamento.
- Enviar pagamentos para o gateway Juntos Se Faz.
- Armazenar os dados e as respostas recebidas do gateway.

Também implementei validações para os dados enviados e tratamento de erros durante a comunicação com o serviço externo.

## Como executar o projeto

Escolhi utilizar Docker para facilitar a configuração do ambiente e evitar que seja necessário instalar e configurar o banco de dados manualmente.

### Pré-requisitos

- Docker Desktop
- Docker Compose

### 1. Clonar o projeto

```bash
git clone https://github.com/julianguedes/payments-api.git
cd payments-api
```

### 2. Configurar o ambiente

Crie os arquivos de configuração:

```powershell
Copy-Item .env.example .env
Copy-Item .env.example .env.docker
```

No arquivo `.env.docker`, configure os dados do banco:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=pagamentos
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

Configure também o acesso ao gateway:

```env
JUNTOS_SEFAZ_BASE_URL=https://www.juntosefaz.com.br/gateway/api/v1
JUNTOS_SEFAZ_TOKEN=seu_token
```

O token deve ser substituído por uma credencial válida. Não compartilhe nem envie esse arquivo para o GitHub.

### 3. Subir o ambiente

Com os arquivos configurados, execute:

```bash
docker compose up -d --build
docker compose exec app php artisan key:generate
```

### 4. Criar as tabelas

Depois que os containers estiverem iniciados, execute:

```bash
docker compose exec app php artisan migrate
```

API estará disponível em:

`http://localhost:8000`

## Documentação da API

Utilizei Swagger para documentar os endpoints e facilitar os testes das requisições.

A documentação interativa pode ser acessada em:

`http://localhost:8000/api/documentation`

## Endpoints disponíveis

| Método | Endpoint | O que faz |
|---|---|---|
| GET | `/api/payments` | Lista os pagamentos |
| POST | `/api/payments` | Cria um pagamento |
| GET | `/api/payments/{id}` | Consulta um pagamento |
| PUT | `/api/payments/{id}` | Atualiza um pagamento |
| DELETE | `/api/payments/{id}` | Exclui um pagamento |

### Exemplo de requisição

Para criar um pagamento, basta enviar uma requisição `POST` para `/api/payments` com os dados:

```json
{
    "description": "Monthly subscription",
    "amount": 99.90,
    "payment_method": "pix"
}
```

A API registra o pagamento e realiza a comunicação com o gateway, armazenando também as informações retornadas pela integração.

## Integração com Juntos Se Faz

A integração foi feita utilizando Bearer Token, com as credenciais armazenadas em variáveis de ambiente.

Quando um pagamento é criado, a API envia os dados para o gateway e registra a resposta recebida, incluindo o identificador da transação e seu status.

Durante os testes, utilizei o ambiente de staging disponibilizado pelo gateway. Por isso, as transações realizadas são simuladas e não representam pagamentos reais.

## Testes

Também desenvolvi testes automatizados para verificar o funcionamento da API, incluindo operações de cadastro, consulta, atualização, exclusão, validações e integração com o gateway.

Para executar os testes, utilize:

```bash
docker compose exec app php artisan test
```

Os testes utilizam SQLite em memória e mocks HTTP para simular as respostas do gateway.

## Sobre o desenvolvimento

Durante a construção do projeto, utilizei ferramentas de inteligência artificial como apoio para pesquisar soluções, tirar dúvidas, revisar implementações e resolver alguns problemas encontrados no caminho.

Todas as alterações foram acompanhadas e testadas durante o desenvolvimento.