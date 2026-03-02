# Deploy para Hostinger (cPanel)

Este projeto foi configurado para ser facilmente implantado em uma hospedagem compartilhada como a Hostinger, que utiliza o painel de controle (hPanel / cPanel).

## Passo a Passo para Deploy

1. **Preparação Local (Opcional, mas recomendado)**
   Certifique-se de que os assets do frontend estão compilados para produção. Caso não tenha feito, rode localmente via Docker:
   ```bash
   docker run --rm -v "${PWD}:/app" -w /app node:20 /bin/sh -c "npm install && npm run build"
   ```

2. **Compactar o Projeto**
   Remova a pasta `node_modules` (pois não é necessária em produção) e compacte todos os arquivos do projeto em um arquivo `.zip`.

3. **Upload para a Hostinger**
   - Acesse o Gerenciador de Arquivos (File Manager) na Hostinger.
   - Navegue até a pasta raiz do seu domínio (geralmente `public_html`).
   - Faça o upload do arquivo `.zip` gerado.
   - Extraia os arquivos diretamente dentro do diretório desejado (`public_html` para o domínio principal).

   > **Nota Importante sobre a pasta public:** Para garantir a segurança em hospedagens compartilhadas, idealmente a raiz do servidor web deve apontar para a pasta `/public` do Laravel. Se a Hostinger não permitir apontar o domínio para uma subpasta, você precisará configurar um arquivo `.htaccess` na raiz para redirecionar as requisições para a pasta `public`.

4. **Configuração do Banco de Dados**
   - No painel da Hostinger, vá até "Bancos de Dados MySQL" e crie um novo banco de dados (anote o nome, usuário e senha).
   - Edite o arquivo `.env` no Gerenciador de Arquivos da Hostinger e atualize as credenciais do MySQL:
     ```env
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://seudominio.com.br

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=nome_do_seu_banco
     DB_USERNAME=usuario_do_banco
     DB_PASSWORD=senha_do_banco
     ```

5. **Executar Migrações do Banco de Dados**
   - Acesse o Terminal SSH da Hostinger (se disponível no seu plano) ou utilize rotas/comandos via arquivo PHP para rodar as migrações:
   ```bash
   php artisan migrate --force
   ```
   - *Alternativa sem SSH:* Crie uma rota temporária ou rode via job para chamar `Artisan::call('migrate', ['--force' => true]);`.

6. **Link Simbólico do Storage**
   - Para que as imagens (como logos, fotos de antes e depois) sejam visíveis, é necessário criar o link simbólico do storage. Execute no terminal SSH:
   ```bash
   php artisan storage:link
   ```

## Script de Deploy (Opcional)
Se o seu plano da Hostinger suporta acesso SSH, você podar usar o arquivo `deploy-hostinger.sh` incluído na pasta raiz.
