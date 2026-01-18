<?php


session_start();

// Carrega o autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\CardapioController;
use App\Controllers\MesaController;
use App\Controllers\UsuarioController;
use App\Controllers\LoginController;
use App\Controllers\PedidoController;
use App\Controllers\FeedbackController;
use App\Controllers\SiteController;
use App\Controllers\ClienteController;
use App\Controllers\ReservaController; 
use App\Models\Cardapio;
use App\Models\Mesa;
use App\Models\Feedback;

// Pega a ação e o ID da URL
$action = $_GET['action'] ?? 'home';
$id = $_GET['id'] ?? null;

// Define quais páginas são protegidas (área do administrador)
$rotas_protegidas = [
    'admin-home',
    'cardapio-index',
    'cardapio-create',
    'cardapio-store',
    'cardapio-edit',
    'cardapio-update',
    'cardapio-delete',
    'mesa-index',
    'mesa-create',
    'mesa-store',
    'mesa-edit',
    'mesa-update',
    'mesa-delete',
    'pedido-show',
    'pedido-addItem',
    'pedido-removeItem',
    'pedido-finish',
    'feedback-index',
    'feedback-delete'
];

// O "PORTEIRO"
if (in_array($action, $rotas_protegidas) && !isset($_SESSION['usuario_id'])) {
    header('Location: index.php?action=login-index');
    exit;
}

// --- O ROTEADOR ---
switch ($action) {
    // --- Rotas de Administrador (Protegidas) ---
    case 'admin-home':
        $totalCardapio = Cardapio::count();
        $totalMesas = Mesa::count();
        $totalFeedbacks = Feedback::count();
        require_once __DIR__ . '/../src/Views/home/index.php';
        break;

    // ... (restante das rotas de admin)
    case 'cardapio-index':
        $controller = new CardapioController();
        $controller->index();
        break;
    case 'cardapio-create':
        $controller = new CardapioController();
        $controller->create();
        break;
    case 'cardapio-store':
        $controller = new CardapioController();
        $controller->store();
        break;
    case 'cardapio-edit':
        $controller = new CardapioController();
        $controller->edit($id);
        break;
    case 'cardapio-update':
        $controller = new CardapioController();
        $controller->update($id);
        break;
    case 'cardapio-delete':
        $controller = new CardapioController();
        $controller->delete($id);
        break;
    case 'mesa-index':
        $controller = new MesaController();
        $controller->index();
        break;
    case 'mesa-create':
        $controller = new MesaController();
        $controller->create();
        break;
    case 'mesa-store':
        $controller = new MesaController();
        $controller->store();
        break;
    case 'mesa-edit':
        $controller = new MesaController();
        $controller->edit($id);
        break;
    case 'mesa-update':
        $controller = new MesaController();
        $controller->update($id);
        break;
    case 'mesa-delete':
        $controller = new MesaController();
        $controller->delete($id);
        break;
    case 'pedido-show':
        $controller = new PedidoController();
        $controller->show($_GET['id_mesa']);
        break;
    case 'pedido-addItem':
        $controller = new PedidoController();
        $controller->addItem();
        break;
    case 'pedido-removeItem':
        $controller = new PedidoController();
        $controller->removeItem($_GET['id_item']);
        break;
    case 'pedido-finish':
        $controller = new PedidoController();
        $controller->finish($id);
        break;
    case 'feedback-index':
        $controller = new FeedbackController();
        $controller->index();
        break;
    case 'feedback-delete':
        $controller = new FeedbackController();
        $controller->delete($id);
        break;
    case 'logout':
        $controller = new LoginController();
        $controller->logout();
        break;

    // --- Rotas Públicas e de Cliente ---
    case 'login-index':
        $controller = new LoginController();
        $controller->index();
        break;
    case 'login-auth':
        $controller = new LoginController();
        $controller->auth();
        break;
    case 'usuario-create':
        $controller = new UsuarioController();
        $controller->create();
        break;
    case 'usuario-store':
        $controller = new UsuarioController();
        $controller->store();
        break;
    case 'feedback-create':
        $controller = new FeedbackController();
        $controller->create();
        break;
    case 'feedback-store':
        $controller = new FeedbackController();
        $controller->store();
        break;
    case 'cardapio-publico':
        $controller = new SiteController();
        $controller->cardapio();
        break;
    case 'cliente-create':
        $controller = new ClienteController();
        $controller->create();
        break;
    case 'cliente-store':
        $controller = new ClienteController();
        $controller->store();
        break;
    case 'cliente-login':
        $controller = new ClienteController();
        $controller->login();
        break;
    case 'cliente-auth':
        $controller = new ClienteController();
        $controller->auth();
        break;
    case 'cliente-dashboard':
        $controller = new ClienteController();
        $controller->dashboard();
        break;
    case 'cliente-logout':
        $controller = new ClienteController();
        $controller->logout();
        break;

    // ROTAS DE RESERVA (NOVAS)
    case 'reserva-create':
        $controller = new ReservaController();
        $controller->create();
        break;
    case 'reserva-store':
        $controller = new ReservaController();
        $controller->store();
        break;

    // --- ROTA PADRÃO PÚBLICA ---
    case 'home':
    default:
        $controller = new SiteController();
        $controller->index();
        break;
}
