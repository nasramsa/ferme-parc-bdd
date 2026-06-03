# 🚀 Script de Mise à Jour - Ferme Parc BDD (PowerShell)
# Usage: .\UPDATE.ps1
# Note: Exécuter en tant qu'administrateur pour le lien symbolique

param(
    [switch]$SkipLink,
    [switch]$TestOnly
)

Write-Host "╔════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  Mise à Jour Ferme Parc BDD           ║" -ForegroundColor Cyan
Write-Host "║  21 Mai 2026                          ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Configuration
$ProjectPath = "c:\xampp\htdocs\ferme-parc-bdd"
$StorageTarget = "$ProjectPath\storage\app\public"
$StorageLink = "$ProjectPath\public\storage"

# Vérifications préalables
Write-Host "🔍 Vérifications préalables..." -ForegroundColor Yellow
if (-Not (Test-Path $ProjectPath)) {
    Write-Host "❌ Dossier projet non trouvé: $ProjectPath" -ForegroundColor Red
    exit 1
}
Write-Host "✅ Projet trouvé" -ForegroundColor Green

# 1. Créer le lien symbolique
if (-Not $SkipLink) {
    Write-Host ""
    Write-Host "1️⃣ Création du lien symbolique..." -ForegroundColor Yellow
    
    if (Test-Path $StorageLink) {
        if ((Get-Item $StorageLink).LinkType -eq "SymbolicLink") {
            Write-Host "✅ Lien symbolique existe déjà" -ForegroundColor Green
        } else {
            Write-Host "⚠️  Fichier existe mais n'est pas un lien symbolique" -ForegroundColor Yellow
            Remove-Item -Path $StorageLink -Force
            cmd /c mklink /D $StorageLink $StorageTarget
            Write-Host "✅ Lien symbolique créé" -ForegroundColor Green
        }
    } else {
        cmd /c mklink /D $StorageLink $StorageTarget
        if ($LASTEXITCODE -eq 0) {
            Write-Host "✅ Lien symbolique créé avec succès" -ForegroundColor Green
        } else {
            Write-Host "❌ Erreur création du lien symbolique" -ForegroundColor Red
            Write-Host "   💡 Exécutez le script en tant qu'administrateur" -ForegroundColor Yellow
        }
    }
}

# 2. Initialiser l'application
if (-Not $TestOnly) {
    Write-Host ""
    Write-Host "2️⃣ Initialisation de l'application..." -ForegroundColor Yellow
    Set-Location $ProjectPath
    
    php artisan app:initialize
    
    Write-Host ""
    Write-Host "3️⃣ Nettoyage des caches..." -ForegroundColor Yellow
    php artisan cache:clear | Out-Null
    php artisan config:clear | Out-Null
    php artisan view:clear | Out-Null
    Write-Host "✅ Caches nettoyés" -ForegroundColor Green
}

# 3. Vérifications finales
Write-Host ""
Write-Host "📊 Vérifications finales..." -ForegroundColor Yellow

# Vérifier le lien symbolique
if (Test-Path $StorageLink) {
    Write-Host "✅ Lien symbolique: OK" -ForegroundColor Green
} else {
    Write-Host "❌ Lien symbolique: MANQUANT" -ForegroundColor Red
}

# Vérifier les répertoires
if (Test-Path "$ProjectPath\storage\app\public") {
    Write-Host "✅ Répertoire storage: OK" -ForegroundColor Green
} else {
    Write-Host "❌ Répertoire storage: MANQUANT" -ForegroundColor Red
}

if (Test-Path "$ProjectPath\app\Helpers\StorageHelper.php") {
    Write-Host "✅ StorageHelper: OK" -ForegroundColor Green
} else {
    Write-Host "❌ StorageHelper: MANQUANT" -ForegroundColor Red
}

# 4. Résumé
Write-Host ""
Write-Host "╔════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║  ✅ Mise à Jour Terminée!             ║" -ForegroundColor Green
Write-Host "╚════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""

Write-Host "📋 Prochaines étapes:" -ForegroundColor Cyan
Write-Host "1️⃣  Lancez: php artisan serve" -ForegroundColor White
Write-Host "2️⃣  Visitez: http://localhost:8000/admin/dashboard" -ForegroundColor White
Write-Host "3️⃣  Testez les photos: /admin/animaux" -ForegroundColor White
Write-Host "4️⃣  Testez les FAQs: /faq" -ForegroundColor White
Write-Host "5️⃣  Testez l'agenda: /admin/agenda" -ForegroundColor White
Write-Host ""

Write-Host "💡 Commandes utiles:" -ForegroundColor Cyan
Write-Host "   - php artisan storage:link          (lien symbolique)" -ForegroundColor Gray
Write-Host "   - php artisan app:initialize        (initialisation)" -ForegroundColor Gray
Write-Host "   - php artisan db:seed               (données de test)" -ForegroundColor Gray
Write-Host "   - php artisan tinker                (console interactive)" -ForegroundColor Gray
Write-Host ""

Write-Host "📖 Documentation:" -ForegroundColor Cyan
Write-Host "   - PLAN_MISE_À_JOUR.md               (ce fichier)" -ForegroundColor Gray
Write-Host "   - TROUBLESHOOTING.md                (dépannage)" -ForegroundColor Gray
Write-Host "   - CORRECTIONS_RÉSUMÉ.md             (résumé des changements)" -ForegroundColor Gray
Write-Host ""

# Option pour lancer le serveur
Write-Host "Voulez-vous lancer le serveur maintenant? (y/n)" -ForegroundColor Yellow
$response = Read-Host
if ($response -eq 'y' -or $response -eq 'Y') {
    Write-Host ""
    Write-Host "🚀 Démarrage du serveur..." -ForegroundColor Green
    Set-Location $ProjectPath
    php artisan serve
}
