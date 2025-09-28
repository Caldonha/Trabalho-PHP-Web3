<p align="center">
  <svg width="900" height="120" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Lista de Compras – Reges Web III">
    <defs>
      <linearGradient id="grad" x1="0" x2="1" y1="0" y2="1">
        <stop offset="0%" stop-color="#9333ea"/>
        <stop offset="50%" stop-color="#3b82f6"/>
        <stop offset="100%" stop-color="#14b8a6"/>
      </linearGradient>
    </defs>
    <rect rx="14" width="100%" height="100" y="10" fill="url(#grad)"/>
    <text x="50%" y="65" dominant-baseline="middle" text-anchor="middle" font-size="30" font-family="Segoe UI, Roboto, Helvetica, Arial, sans-serif" fill="#ffffff" font-weight="700">Lista de Compras • Reges Web III</text>
  </svg>
</p>

<p align="center">
  <a href="#"><img src="https://img.shields.io/badge/Laravel-12-red?logo=laravel" alt="Laravel 12"></a>
  <a href="#"><img src="https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white" alt="PHP 8.2"></a>
  <a href="#"><img src="https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white" alt="Docker Compose"></a>
  <a href="#"><img src="https://img.shields.io/badge/License-MIT-yellow" alt="MIT License"></a>
</p>

# Lista de Compras (Laravel) – Projeto Reges Web III

## Demonstração
Link com a demonstração do sistema: [https://youtu.be/ICvgaOdrsko]


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="200" alt="Laravel Logo"></a></p>

Uma aplicação web em Laravel para gerenciar Produtos, Categorias e Listas de Compras, com foco em usabilidade e estética.

## Destaques e melhorias implementadas

- Produtos
  - Bloqueio de cadastro/edição com categorias inativas (UI só mostra categorias ativas e validação no backend).
  - Campo "quantidade" adicionado ao produto (persistência, validação e exibição).
- Listagem de Produtos
  - Campo de busca por texto no topo da tabela.
  - Exibição da cor da categoria como badge.
  - Nova coluna "Quantidade".
  - Exibição de status com badge.
- Página de Detalhes do Produto
  - Badges com cor para Categoria e Status.
  - Botões de ação com ícones (Editar/Excluir).
  - Datas de criação e última atualização.
- Layout
  - Navbar: removido o item "Lista" do menu.
  - Rodapé: crédito adicional — "Editado por: Vitor Caldonha" — ao lado de "Desenvolvido por: Prof. Esp. Marcos Vinicius Campez".

## Stack e Ferramentas

- Laravel, Blade, Vite
- Docker Compose (ambiente Laravel/Sail)
- MySQL (via Docker) – acesso também por MySQL Workbench

## Como executar

1. Pré-requisitos
   - Docker Desktop instalado e em execução.

2. Configuração
   - Copie `.env.example` para `.env` (se necessário) e confirme as variáveis de banco:
     - `DB_CONNECTION=mysql`
     - `DB_HOST=mysql`
     - `DB_PORT=3306`
     - `DB_DATABASE=laravel`
     - `DB_USERNAME=sail`
     - `DB_PASSWORD=password`

3. Subir os serviços
   - `docker compose up -d`

4. Instalar dependências e preparar a aplicação (se necessário)
   - `docker compose exec laravel.test composer install`
   - `docker compose exec laravel.test php artisan key:generate`
   - `docker compose exec laravel.test php artisan migrate`

5. Acessar no navegador
   - `http://localhost:8080/` (servidor já configurado no ambiente).

## Acesso ao banco pelo MySQL Workbench

Crie uma nova conexão com:
- Hostname: `127.0.0.1`
- Port: `3306`
- Username: `sail`
- Password: `password`
- Default Schema: `laravel`

Observação: no `.env` o `DB_HOST` é `mysql` (nome do serviço Docker para uso interno pelo Laravel). No Workbench, use `127.0.0.1`.

## Testes rápidos das funcionalidades

- Categorias Inativas: na criação/edição de produtos, apenas categorias ativas aparecem; se tentar salvar com categoria inativa, o backend bloqueia.
- Quantidade: ao criar/editar um produto, informe a quantidade (inteiro, mínimo 0); a quantidade aparece na listagem e nos detalhes.
- Estética: badges de categoria/status, ícones de ação e datas de criação/atualização no detalhamento.
- Navbar/Rodapé: item "Lista" removido do menu; rodapé com créditos atualizados.

## Arquivos relevantes

- Listagem de produtos: <mcfile name="table-product-index.blade.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\resources\views\app\components\table-product-index.blade.php"></mcfile>
- Página de detalhes: <mcfile name="show.blade.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\resources\views\app\products\show.blade.php"></mcfile>
- Navbar: <mcfile name="navbar.blade.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\resources\views\app\components\navbar.blade.php"></mcfile>
- Rodapé: <mcfile name="footer.blade.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\resources\views\app\components\footer.blade.php"></mcfile>
- Validação de Produto: <mcfile name="ProductRequest.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\app\Http\Requests\ProductRequest.php"></mcfile>
- Serviço de Produtos: <mcfile name="ProductServices.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\app\Services\ProductServices.php"></mcfile>
- Modelo de Produto: <mcfile name="Product.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\app\Models\Product.php"></mcfile>
- Migração (quantidade): <mcfile name="2025_09_28_120000_add_quantity_to_products_table.php" path="c:\Users\Caldonha\Desktop\Trabalho PHP Prova\reges-webiii\database\migrations\2025_09_28_120000_add_quantity_to_products_table.php"></mcfile>

## Licença

Projeto acadêmico para fins educacionais.


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
