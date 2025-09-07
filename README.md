Instalação
Siga estes passos para configurar e rodar o projeto localmente:

Clone o repositório

Bash

git clone [URL_DO_SEU_REPOSITORIO]
cd sistema-de-vendas
Instale as dependências do Composer

Bash

composer install
Configure o arquivo .env
Copie o arquivo de exemplo e configure o banco de dados.

Bash

cp .env.example .env
Abra o arquivo .env e atualize as seguintes linhas com as suas credenciais de banco de dados:

Ini, TOML

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
Gere a chave da aplicação

Bash

php artisan key:generate
Rode as migrações e o seeder
Este comando irá criar as tabelas no seu banco de dados e inserir os dados de teste (um usuário, produtos e clientes).

Bash

php artisan migrate:fresh --seed
Instale e compile as dependências do front-end

Bash

npm install
npm run dev
Inicie o servidor de desenvolvimento do Laravel

Bash

php artisan serve
O aplicativo estará disponível em http://127.0.0.1:8000.

Acesso e Uso
URL de Acesso: http://127.0.0.1:8000

Usuário de Teste:

Email: test@example.com

Senha: password

Após o login, você será direcionado para o dashboard e poderá navegar pelos menus de Clientes, Produtos e Vendas.