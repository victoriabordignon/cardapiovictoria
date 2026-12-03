# Mesa Aberta

Aplicação Laravel para restaurantes gerenciarem seus cardápios e receberem pedidos de clientes autenticados. Cada conta é isolada: ela mantém suas próprias categorias, pratos e pedidos recebidos. O carrinho e cada pedido pertencem a um único restaurante.

## Requisitos

- PHP 8.2+
- Composer
- Node.js e npm

O projeto usa Laravel 12, Livewire 3 e Tailwind CSS 4 já declarados nas dependências; não são necessários pacotes adicionais.

## Configuração local

1. Instale as dependências PHP e JavaScript (`composer install` e `npm install`).
2. Configure o `.env`, a chave da aplicação e a conexão SQLite.
3. Crie as tabelas e os pratos de demonstração:

   ```sh
   php artisan migrate --seed
   ```

4. Habilite as imagens enviadas pelos restaurantes:

   ```sh
   php artisan storage:link
   ```

5. Compile os arquivos de interface:

   ```sh
   npm run build
   ```

6. Inicie o servidor local com `php artisan serve`.

O seeder cria o restaurante de demonstração **Bistrô Aurora**, quatro categorias e dez pratos. Cada restaurante também pode cadastrar imagens por upload (armazenadas no disco público) ou informar uma URL HTTPS.

## Fluxos

- Acesse `/` para entrar ou criar uma conta. O nome da conta identifica o restaurante.
- Após entrar, `/restaurants` lista os restaurantes com pratos disponíveis; cada cardápio e pedido exige autenticação.
- `/admin` permite gerenciar as categorias e os pratos da conta atual.
- `/admin/orders` mostra os pedidos recebidos, com transições de status controladas.
- `/my/orders` mostra o histórico de pedidos do cliente.

Depois de enviar um pedido, o cliente escolhe Pix, cartão presencial ou dinheiro e vê uma tela de agradecimento com o resumo da compra. A escolha é registrada para combinar o pagamento diretamente com o restaurante; não há cobrança online nem coleta de dados de cartão. O restaurante confirma manualmente o recebimento.

Os pedidos guardam nome e preço dos pratos no momento da compra, para manter o histórico mesmo se o cardápio mudar depois.
