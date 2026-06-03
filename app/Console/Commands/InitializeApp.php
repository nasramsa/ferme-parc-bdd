<?php

namespace App\Console\Commands;

use App\Helpers\StorageHelper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InitializeApp extends Command
{
    protected $signature = 'app:initialize';
    protected $description = 'Initialise l\'application (storage link, cache, migrations)';

    public function handle()
    {
        $this->line('');
        $this->info('🚀 Initialisation de l\'application Ferme Parc BDD...');
        $this->line('');

        // 1. Vérifier le storage
        $this->line('📦 Vérification du stockage...');
        $health = StorageHelper::healthCheck();

        foreach ($health as $check => $status) {
            $icon = $status ? '✅' : '❌';
            $this->line("  $icon {$check}");
        }

        // 2. Créer le lien symbolique si nécessaire
        if (!$health['symlink_exists']) {
            $this->line('');
            $this->warn('⚠️  Le lien symbolique du storage n\'existe pas.');
            if ($this->confirm('Créer le lien symbolique public/storage ?', true)) {
                if (StorageHelper::ensureStorageSymlink()) {
                    $this->info('✅ Lien symbolique créé avec succès.');
                } else {
                    $this->error('❌ Impossible de créer le lien symbolique.');
                }
            }
        }

        // 3. Nettoyer le cache
        $this->line('');
        $this->line('🧹 Nettoyage du cache...');
        Artisan::call('config:clear');
        $this->info('✅ Config cache vidé.');
        Artisan::call('cache:clear');
        $this->info('✅ Application cache vidé.');
        Artisan::call('view:clear');
        $this->info('✅ View cache vidé.');

        // 4. Vérifier les migrations
        $this->line('');
        $this->line('🗄️ État des migrations...');
        Artisan::call('migrate:status');

        $this->line('');
        $this->info('✅ Initialisation terminée !');
        $this->line('');
        $this->comment('Prochaines étapes:');
        $this->line('  1. Vérifier que les photos s\'affichent');
        $this->line('  2. Ajouter des FAQs en back-office');
        $this->line('  3. Tester l\'agenda');
        $this->line('  4. Essayer les onglets du dashboard');
        $this->line('');
    }
}
