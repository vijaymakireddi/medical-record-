# Update XAMPP Configuration
# This script copies the updated database configuration to XAMPP directory

$sourceConfig = "C:\Users\DELL\Desktop\medical record\config\database.php"
$xamppConfig = "C:\xampp\htdocs\medical record\config\database.php"

Write-Host "Updating XAMPP database configuration..." -ForegroundColor Yellow

if (Test-Path $sourceConfig) {
    # Create backup
    if (Test-Path $xamppConfig) {
        $backupPath = $xamppConfig + ".backup." + (Get-Date -Format "yyyyMMdd-HHmmss")
        Copy-Item $xamppConfig $backupPath -Force
        Write-Host "Backup created: $backupPath" -ForegroundColor Green
    }
    
    # Copy new configuration
    Copy-Item $sourceConfig $xamppConfig -Force
    Write-Host "Configuration updated successfully!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Next steps:" -ForegroundColor Cyan
    Write-Host "1. Try registering again in your browser" -ForegroundColor White
    Write-Host "2. If it still fails, you may need to update the password in config\database.php" -ForegroundColor White
} else {
    Write-Host "Error: Source configuration file not found!" -ForegroundColor Red
}

Write-Host ""
Write-Host "Press any key to continue..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
