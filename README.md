# SisGestoQ - API Rest (Backend)

O **SisGestoQ** é uma plataforma multitenancy voltada para o Terceiro Setor, desenvolvida para centralizar, otimizar e monitorar a logística humanitária descentralizada de doações e campanhas solidárias. O sistema transforma dados operacionais em indicadores visuais transparentes, apoiando diretamente ações sociais como a *Missão Humanitária do Marajó*, campanhas de segurança alimentar e projetos educacionais comunitários.

Este repositório contém exclusivamente a **API REST** do ecossistema, responsável por gerenciar as regras de negócio, persistência de dados, controle de estoque, auditoria e governança institucional.

---

## 🔗 Ecossistema do Projeto

Para conferir a interface do usuário (Landing Page e Painel de Gestão), acesse o repositório do front-end:
👉 **[Repositório SisGestoQ - Front-End (Quasar/Vue.js)](https://github.com/DouglasHGP/sisgestoq-front)**

---

## 🛠️ Tecnologias Utilizadas

*   **Framework Principal:** Laravel (PHP)
*   **Autenticação e Segurança:** Laravel Breeze & Laravel Sanctum
*   **Padronização de API REST:** Orion (Facilitador de recursos CRUD padronizados)
*   **Banco de Dados:** MySQL
*   **Servidor de Produção:** Nginx em VPS Dedicada (Hostinger) com certificados SSL via Certbot

---

## 📌 Principais Recursos da API

*   **Arquitetura Multitenancy:** Isolamento completo de dados por organização eclesiástica ou filantrópica.
*   **Gerenciamento de Campanhas:** Endpoints para criação, monitoramento de progresso e clonagem rápida de campanhas com suas respectivas metas.
*   **Controle Logístico Rastreável:** Lógicas rigorosas para registro de entradas (donativos) e saídas (entregas/repasses), blindando o sistema contra saldo físico negativo no estoque.
*   **Portal de Transparência Real-Time:** Rota pública customizada para fornecer dados consolidados de arrecadação diretamente para a Landing Page institucional.

---

## 🗂️ Estrutura de Rotas Relevantes

A API expõe rotas públicas e rotas estritamente protegidas via Sanctum:

```php
// Rotas Públicas
Route::get('public/portal-dados', [PortalController::class, 'dadosIniciais']);
Route::post('/onboarding', [OnboardingController::class, 'store']);

// Rotas Protegidas (auth:sanctum)
Route::get('dashboard', [DashboardController::class, 'index']);
Route::post('donativos/{id}/checkin', [CheckinDonativoController::class, 'checkin']);
Route::post('campanhas/{id}/clonar', [CampanhaController::class, 'clonar']);

// Recursos Padronizados Orion (CRUDs Isolados por Tenant)
Orion::resource('campanhas', CampanhaController::class);
Orion::resource('estoque', EstoqueController::class);
Orion::resource('donativos', DonativoController::class);
Orion::resource('entregas', EntregaController::class);
