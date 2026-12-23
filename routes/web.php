<?php

use App\Helpers\MachineHelper;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ChargesController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\DarticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EncaissementController;
use App\Http\Controllers\EntreeController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\ListedetailsController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MethodesController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RemboursementController;
use App\Http\Controllers\RemiseController;
use App\Http\Controllers\SortieController;
use App\Http\Controllers\StatController;
use App\Http\Controllers\TierController;
use App\Http\Controllers\UniteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenteController;
use App\Livewire\ClotureCaisse;
use App\Livewire\CreateEncaissementFournisseur;
use App\Livewire\DetailsCaisse;
use App\Livewire\HistoriqueCaisses;
use App\Livewire\ListeEncaissement;
use App\Livewire\ListeVentesHorsStock;
use App\Livewire\OuvrirCaisse;
use App\Livewire\PointOfSale;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use League\CommonMark\CommonMarkConverter;
use Spatie\Permission\Models\Permission;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/clear-cache', function() {
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    return 'Caches cleared!';
});

Route::get('/check-auth', function() {
    return [
        'jetstream' => class_exists('Laravel\Jetstream\JetstreamServiceProvider'),
        'fortify' => class_exists('Laravel\Fortify\FortifyServiceProvider'),
        'providers' => array_keys(app()->getProviders()),
    ];
});

Route::get('/debug-routes', function() {
    $routes = [];
    foreach (app('router')->getRoutes()->getRoutes() as $route) {
        if (str_contains($route->uri(), 'login') || str_contains($route->uri(), 'register')) {
            $routes[] = $route->uri();
        }
    }
    return response()->json([
        'jetstream_installed' => class_exists('Laravel\Jetstream\Jetstream'),
        'fortify_installed' => class_exists('Laravel\Fortify\Fortify'),
        'auth_routes' => $routes
    ]);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/activation', [LicenseController::class, 'form'])->name('activation.form');
Route::post('/activation', [LicenseController::class, 'activate'])->name('activation.submit');

Route::get('lang/{lang}', function ($lang) {
    app()->setLocale($lang);
    session()->put('locale', $lang);
    return redirect()->route('dashboard');
})->name('lang');

// Admin Routes
Route::group(['middleware' => ['isAdmin']], function () {
    Route::resource('permissions', PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [PermissionController::class, 'destroy']);
    Route::resource('roles', App\Http\Controllers\RoleController::class);
    Route::get('roles/{roleId}/delete', [App\Http\Controllers\RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'addPermissionToRole']);
    Route::put('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'givePermissionToRole']);
    Route::get('users/{userId}/delete', [UserController::class, 'destroy']);
});

// Auth & License Protected Routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'license',
])->group(function () {

    // --- DASHBOARDS ---
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard1', [DashboardController::class, 'dashboard1'])->name('dashboard1');
    Route::get('/dashboard2', [DashboardController::class, 'dashboard2'])->name('dashboard2');
    Route::get('/dashboard3', [DashboardController::class, 'dashboard3'])->name('dashboard3');
    Route::get('/dashboard4', [DashboardController::class, 'dashboard4'])->name('dashboard4');
    Route::get('/dashboard5', [DashboardController::class, 'dashboard5'])->name('dashboard5');
    Route::get('/dashboard6', [DashboardController::class, 'dashboard6'])->name('dashboard6');
    Route::get('/dashboard7', [DashboardController::class, 'dashboard7'])->name('dashboard7');

    // --- TIERS : CLIENTS ---
    Route::get('/tiers', [TierController::class, 'index'])->name('tiers.clients');
    Route::prefix('clients')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('tiers.clients.index');
        Route::post('/store-client', [ClientController::class, 'store'])->name('tiers.clients.store');
        Route::get('/create-client', [ClientController::class, 'create'])->name('tiers.clients.create');
        Route::get('/edit-client/{client}', [ClientController::class, 'edit'])->name('tiers.clients.edit');
    });
    
    // --- TIERS : PAIEMENTS CLIENTS ---
    Route::prefix('paiements')->group(function () {
        Route::get('/', [PaiementController::class, 'index'])->name('tiers.clients.paiements.index');
        Route::post('/store-paiement', [PaiementController::class, 'store'])->name('tiers.clients.paiements.store');
        Route::get('/create-paiement', [PaiementController::class, 'create'])->name('tiers.clients.paiements.create');
        Route::get('/edit-paiement/{paiement}', [PaiementController::class, 'edit'])->name('tiers.clients.paiements.edit');
    });

    // --- TIERS : REMBOURSEMENTS (Contrôleur) ---
    Route::prefix('remboursements')->group(function () {
        Route::get('/', [RemboursementController::class, 'index'])->name('remboursements.index');
        Route::post('/store-remboursement', [RemboursementController::class, 'store'])->name('remboursements.store');
        Route::get('/edit-remboursement/{remboursement}', [RemboursementController::class, 'edit'])->name('remboursements.edit');
        // Ajout de la création qui était gérée par Livewire avant, si vous voulez la garder via contrôleur, ajoutez la méthode create() dans le contrôleur
        Route::get('/create', [RemboursementController::class, 'create'])->name('remboursements.create');
    });

    // --- TIERS : FOURNISSEURS ---
    Route::prefix('fournisseurs')->group(function () {
        Route::get('/', [FournisseurController::class, 'index'])->name('tiers.fournisseurs.index');
        Route::get('/create-fournisseur', [FournisseurController::class, 'create'])->name('tiers.fournisseurs.create');
        Route::get('/create-pfournisseur', [FournisseurController::class, 'pcreate'])->name('tiers.fournisseurs.pcreate');
        Route::get('/index-pfournisseur', [FournisseurController::class, 'pindex'])->name('tiers.fournisseurs.pindex');
        Route::get('/edit-fournisseur/{fournisseur}', [FournisseurController::class, 'edit'])->name('tiers.fournisseurs.edit');
        
        // Encaissements Fournisseurs
        Route::get('/encaissement', [EncaissementController::class,'create'])->name('tiers.fournisseurs.encaisse');
        // Route::get('/encaissement', CreateEncaissementFournisseur::class)->name('tiers.fournisseurs.encaisse');
    });
    
    Route::get('/encaissements', [EncaissementController::class, 'index'])->name('tiers.fournisseurs.encaisse_index');

    // --- DETAILS TIERS ---
    Route::get('/clients/{client}/details', [ClientController::class,'details'])->name('tiers.clients.details');
    Route::get('/fournisseurs/{fournisseur}/details', [FournisseurController::class,'details'])->name('tiers.fournisseurs.details');
    // Route::get('/clients/{id}/details', \App\Livewire\DetailsClient::class)->name('tiers.clients.details');
    // Route::get('/fournisseurs/{id}/details', \App\Livewire\DetailsFournisseur::class)->name('tiers.fournisseurs.details');

    // --- USERS ---
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/create-user', [UserController::class, 'create'])->name('users.create');
        Route::get('/edit-user/{user}', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('users.update');
    });

    // --- METHODES ---
    Route::prefix('methodes')->group(function () {
        Route::get('/', [MethodesController::class, 'index'])->name('methodes.index');
        Route::get('/create-methode', [MethodesController::class, 'create'])->name('methodes.create');
        Route::post('/create-methode', [MethodesController::class, 'store'])->name('methodes.store');
        Route::get('/edit-methode/{methode}', [MethodesController::class, 'edit'])->name('methodes.edit');
        Route::post('/update-methode/{methode}', [MethodesController::class, 'update'])->name('methodes.update');
        Route::get('/{id}/reset', [MethodesController::class, 'resetSolde'])->name('methodes.reset');
        });

    // --- MENUS ---
    Route::prefix('menus')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('menus.index');
        Route::get('/create-menu', [MenuController::class, 'create'])->name('menus.create');
        Route::get('/edit-menu/{menu}', [MenuController::class, 'edit'])->name('menus.edit');
    });

    // --- CONFIGS ---
    Route::prefix('configs')->group(function () {
        Route::get('/', [ConfigController::class, 'index'])->name('configs.index');
        Route::get('/create-config', [ConfigController::class, 'create'])->name('configs.create');
        Route::get('/create-societe', [ConfigController::class, 'createsoc'])->name('configs.societe.createsoc');
        Route::get('/edit-config/{config}', [ConfigController::class, 'edit'])->name('configs.edit');
        Route::get('/edit-societe/{societe}', [ConfigController::class, 'editsoc'])->name('configs.societe.editsoc');
        Route::get('/societe', [ConfigController::class, 'societe'])->name('configs.societe.index');
        Route::get('/monnaie', [ConfigController::class, 'monnaie'])->name('configs.monnaie');
        Route::get('/unite', [ConfigController::class, 'unite'])->name('configs.unite');
        Route::get('/create-monnaie', [ConfigController::class, 'createmonnaie'])->name('configs.monnaie.create');
        Route::get('/edit-monnaie/{monnaie}', [ConfigController::class, 'editmonnaie'])->name('configs.monnaie.edit');
        
        Route::get('/langue', [ConfigController::class, 'langue'])->name('configs.langue');
        Route::get('/stock', [ConfigController::class, 'stock'])->name('configs.stock');
        Route::get('/categories', [ConfigController::class, 'categories'])->name('configs.categories');
    });

    // --- STATS & OPERATIONS ---
    Route::prefix('stats')->group(function () {
        Route::get('/', [StatController::class, 'index'])->name('stats.index');
        Route::get('/methodes', [StatController::class, 'methodes'])->name('stats.methodes');
        Route::get('/traces', [ConfigController::class, 'traces'])->name('stats.traces');
    });
    Route::prefix('operation')->group(function () {
        Route::get('/', [OperationController::class, 'index'])->name('operation.index');
        Route::get('/list', [OperationController::class, 'list'])->name('operation.list');
        Route::get('/edit-operation/{operation}', [OperationController::class, 'edit'])->name('operation.edit');
        Route::get('/sauvegarde_restauration', [OperationController::class, 'sauvegarde_restauration'])->name('operation.sauvegarde_restauration');
        Route::get('/restauration', [OperationController::class, 'restauration'])->name('operation.restauration');
    });
    // --- VENTES ---
    Route::prefix('ventes')->group(function () {
        Route::get('/', [VenteController::class, 'index'])->name('ventes.index');
        Route::get('/create-vente', [VenteController::class, 'create'])->name('ventes.create');
        Route::get('/create-venteg', [VenteController::class, 'createg'])->name('ventes.create_g');
        Route::get('/edit-vente/{vente}', [VenteController::class, 'edit'])->name('ventes.edit');
        Route::get('/print-vente/{vente}', [VenteController::class, 'print'])->name('ventes.print');
    });

    // --- FACTURES ---
    Route::prefix('factures')->group(function () {
        Route::get('/', [FactureController::class, 'index'])->name('factures.index');
        Route::get('/print-facture/{facture}', [FactureController::class, 'print2'])->name('factures.print2');
        Route::get('/{facture}/print', [FactureController::class, 'print'])->name('factures.print');
        Route::get('/detail-facture/{facture}', [FactureController::class, 'detail'])->name('factures.detail');
        Route::get('/detail-vente/{vente}', [FactureController::class, 'detailv'])->name('factures.detailv');
        Route::get('/pdf-facture/{facture}', [FactureController::class, 'pdf2'])->name('factures.pdf2');
        Route::get('/{facture}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');
        Route::get('/ticket/{facture}', [FactureController::class, 'printTicket'])->name('factures.ticket');
    });

    // --- REMISES ---
    Route::prefix('remises')->group(function () {
        Route::get('/', [RemiseController::class, 'index'])->name('remises.index');
    });

    // --- ENTREES / SORTIES / INVENTAIRE ---
    Route::prefix('entrees')->group(function () {
        Route::get('/', [EntreeController::class, 'index'])->name('entrees.index');
        Route::get('/create-entree', [EntreeController::class, 'create'])->name('entrees.create');
        Route::get('/edit-entree/{entree}', [EntreeController::class, 'edit'])->name('entrees.edit');
    });
    Route::prefix('sorties')->group(function () {
        Route::get('/', [SortieController::class, 'index'])->name('sorties.index');
        Route::get('/create-sortie', [SortieController::class, 'create'])->name('sorties.create');
        Route::get('/detail-sortie', [SortieController::class, 'detail'])->name('sorties.detail');
        Route::get('/edit-sortie/{sortie}', [SortieController::class, 'edit'])->name('sorties.edit');
    });
    Route::get('/historique-mouvements', \App\Livewire\HistoriqueMouvements::class)->name('historique.mouvements');

    // --- ARTICLES (STOCK) ---
    Route::prefix('articles')->group(function () {
        Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/inventaire', [ArticleController::class, 'inventaire'])->name('articles.inventaire');
        Route::get('/create-article', [ArticleController::class, 'create'])->name('articles.create');
        Route::get('/edit-article/{article}', [ArticleController::class, 'edit'])->name('articles.edit');
    });

    // --- ARTICLES HORS STOCK ---
    Route::prefix('articles-hors-stock')->group(function () {
        Route::get('/', [ArticleController::class, 'indexHorsStock'])->name('articles.hors_stock.index');
        Route::get('/create', [ArticleController::class, 'createHorsStock'])->name('articles.hors_stock.create');
        Route::get('/edit/{article}', [ArticleController::class, 'editHorsStock'])->name('articles.hors_stock.edit');
    });

    // --- UNITES & DÉTAILS ---
    Route::prefix('unites')->group(function () {
        Route::get('/', [UniteController::class, 'index'])->name('unites.index');
        Route::get('/create-unite', [UniteController::class, 'create'])->name('unites.create');
        Route::get('/edit-unite/{unite}', [UniteController::class, 'edit'])->name('unites.edit');
    });
    Route::prefix('darticles')->group(function () {
        Route::get('/', [DarticleController::class, 'index'])->name('darticles.index');
        Route::get('/create-darticle', [DarticleController::class, 'create'])->name('darticles.create');
    });
    Route::prefix('listedetails')->group(function () {
        Route::get('/operation', [ListedetailsController::class, 'operation'])->name('darticles.listedetails.operation');
    });

    // --- CHARGES (Appel via Contrôleur) ---
    Route::get('/charges', [ChargesController::class, 'index'])->name('charges.index');
    Route::get('/charges/create', [ChargesController::class, 'create'])->name('charges.create');

    // --- BACKUP & OUTILS ---
    Route::get('/backup', [BackupController::class, 'backup'])->name('backup.create');
    Route::post('/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::get('/backup-diagnose', [BackupController::class, 'diagnose']);
    Route::get('/test-machine-id', function () { return MachineHelper::machineId(); });

    // --- DOCUMENTATION ---
    Route::get('/documentation', function () {
        return redirect()->route('documentation.show', 'user_guide');
    })->name('documentation');
    Route::get('/documentation/{page}', function ($page) {
        $lang = session('locale', 'fr');
        $folder = ($lang === 'ar') ? 'docs/ar/' : 'docs/'; 
        $allowedPages = [
            'user_guide' => $folder . 'USER_GUIDE.md',
            'demarrage' => $folder . 'modules/demarrage.md',
            'prerequis-client' => $folder . 'modules/prerequis-client.md',
            'articles' => $folder . 'modules/articles.md',
            'ventes' => $folder . 'modules/ventes.md',
            'achats' => $folder . 'modules/achats.md',
            'tiers' => $folder . 'modules/tiers.md',
            'inventaire' => $folder . 'modules/inventaire.md',
            'sorties' => $folder . 'modules/sorties.md',
            'tresorerie-clients' => $folder . 'modules/tresorerie-clients.md',
            'tresorerie-fournisseurs' => $folder . 'modules/tresorerie-fournisseurs.md',
            'methodes-paiement' => $folder . 'modules/methodes-paiement.md',
            'admin_guide' => $folder . 'ADMIN_GUIDE.md',
            'resto-pos' => $folder . 'modules/resto-pos.md',
            'remboursements' => $folder . 'modules/remboursements.md',
            'journal-mouvements' => $folder . 'modules/journal-mouvements.md',
            'charges' => $folder . 'modules/charges.md',
            'contact' => $folder . 'modules/contact.md',
        ];
        if (!array_key_exists($page, $allowedPages)) { abort(404); }
        $path = base_path($allowedPages[$page]);
        if (!File::exists($path)) { abort(404); }
        $converter = new CommonMarkConverter(['html_input' => 'allow', 'allow_unsafe_links' => true]);
        $content = $converter->convert(File::get($path));
        return view('documentation', ['content' => $content, 'current_page' => $page]);
    })->name('documentation.show');

    // --- PROFIL ---
    Route::get('/user/profile', function () {
        return redirect()->route('dashboard')->with('danger', 'La gestion de profil est désactivée.');
    })->name('profile.show');

    // --- CAISSE / POS ---
    Route::prefix('caisse')->group(function () {
        Route::get('/ouvrir', OuvrirCaisse::class)->name('caisse.ouvrir');
        Route::get('/pos', PointOfSale::class)->name('pos.index');
        Route::get('/cloturer', ClotureCaisse::class)->name('caisse.cloturer');
        Route::get('/liste', HistoriqueCaisses::class)->name('caisse.liste');
        Route::get('/details/{id}', DetailsCaisse::class)->name('caisse.details');
        Route::get('/ventes-hors_stock', ListeVentesHorsStock::class)->name('caisse.ventes_hors_stock');
        Route::get('/ticket-caisse/{caisse}', [FactureController::class, 'printTicketCaisse'])->name('caisses.ticket');
    });

});