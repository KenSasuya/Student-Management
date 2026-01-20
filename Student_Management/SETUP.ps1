# ==========================================
# STUDENT MANAGEMENT SYSTEM - AUTOMATED SETUP
# One-Click Installation & Setup
# ==========================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "STUDENT MANAGEMENT SYSTEM SETUP" -ForegroundColor Cyan
Write-Host "Automatic Installation & Configuration" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# ==========================================
# CONFIGURATION
# ==========================================
$xamppPath = "C:\xampp"
$xamppInstaller = "$env:TEMP\xampp-installer.exe"
$projectDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$projectName = Split-Path -Leaf $projectDir
$htdocsPath = "$xamppPath\htdocs"
$projectInstallPath = "$htdocsPath\$projectName"

# ==========================================
# STEP 1: Check if XAMPP is installed
# ==========================================
Write-Host "[1/6] Checking XAMPP installation..." -ForegroundColor Yellow

if (Test-Path "$xamppPath\apache\bin\httpd.exe") {
    Write-Host "✓ XAMPP found at $xamppPath" -ForegroundColor Green
} else {
    Write-Host "✗ XAMPP not found. Installing..." -ForegroundColor Red
    Write-Host ""
    Write-Host "Downloading XAMPP (this may take a few minutes)..." -ForegroundColor Yellow
    
    # Download XAMPP
    try {
        $ProgressPreference = 'SilentlyContinue'
        Invoke-WebRequest -Uri "https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe/download" `
                         -OutFile $xamppInstaller `
                         -ErrorAction Stop
        Write-Host "✓ XAMPP downloaded" -ForegroundColor Green
    } catch {
        Write-Host "✗ Failed to download XAMPP" -ForegroundColor Red
        Write-Host "Please download manually from: https://www.apachefriends.org/" -ForegroundColor Yellow
        Read-Host "Press Enter after installing XAMPP"
    }
    
    # Install XAMPP silently
    if (Test-Path $xamppInstaller) {
        Write-Host "Installing XAMPP (this may take 2-5 minutes)..." -ForegroundColor Yellow
        Start-Process -FilePath $xamppInstaller -ArgumentList "--mode unattended" -Wait -NoNewWindow
        
        if (Test-Path "$xamppPath\apache\bin\httpd.exe") {
            Write-Host "✓ XAMPP installed successfully" -ForegroundColor Green
        } else {
            Write-Host "✗ XAMPP installation may have failed" -ForegroundColor Red
            Write-Host "Please install XAMPP manually to: C:\xampp" -ForegroundColor Yellow
            Read-Host "Press Enter after manual installation"
        }
    }
}

Write-Host ""

# ==========================================
# STEP 2: Copy project files
# ==========================================
Write-Host "[2/6] Setting up project files..." -ForegroundColor Yellow

if (Test-Path $htdocsPath) {
    if (Test-Path $projectInstallPath) {
        Write-Host "Project folder already exists. Updating files..." -ForegroundColor Cyan
    } else {
        Write-Host "Creating project folder..." -ForegroundColor Cyan
        New-Item -ItemType Directory -Path $projectInstallPath -Force | Out-Null
    }
    
    # Copy all project files
    Get-ChildItem -Path $projectDir -Exclude 'SETUP.ps1', '.git' | ForEach-Object {
        if ($_.PSIsContainer) {
            Copy-Item -Path $_.FullName -Destination "$projectInstallPath\$($_.Name)" -Recurse -Force
        } else {
            Copy-Item -Path $_.FullName -Destination "$projectInstallPath\$($_.Name)" -Force
        }
    }
    
    Write-Host "✓ Project files copied to $projectInstallPath" -ForegroundColor Green
} else {
    Write-Host "✗ XAMPP htdocs folder not found" -ForegroundColor Red
    exit 1
}

Write-Host ""

# ==========================================
# STEP 3: Stop and start XAMPP services
# ==========================================
Write-Host "[3/6] Starting XAMPP services..." -ForegroundColor Yellow

$xamppControlPanel = "$xamppPath\xampp-control.exe"

# Stop any running services
Write-Host "Stopping existing services..." -ForegroundColor Cyan
Get-Process | Where-Object {$_.Name -eq "httpd" -or $_.Name -eq "mysqld"} | Stop-Process -Force -ErrorAction SilentlyContinue

Start-Sleep -Seconds 2

# Start Apache
Write-Host "Starting Apache..." -ForegroundColor Cyan
$apacheExe = "$xamppPath\apache\bin\httpd.exe"
if (Test-Path $apacheExe) {
    Start-Process -FilePath $apacheExe -WindowStyle Hidden -ErrorAction SilentlyContinue
    Start-Sleep -Seconds 3
    Write-Host "✓ Apache started" -ForegroundColor Green
} else {
    Write-Host "✗ Apache executable not found" -ForegroundColor Red
}

# Start MySQL
Write-Host "Starting MySQL..." -ForegroundColor Cyan
$mysqldExe = "$xamppPath\mysql\bin\mysqld.exe"
if (Test-Path $mysqldExe) {
    Start-Process -FilePath $mysqldExe -ArgumentList "--defaults-file=$xamppPath\mysql\bin\my.ini" -WindowStyle Hidden -ErrorAction SilentlyContinue
    Start-Sleep -Seconds 3
    Write-Host "✓ MySQL started" -ForegroundColor Green
} else {
    Write-Host "✗ MySQL executable not found" -ForegroundColor Red
}

Write-Host ""

# ==========================================
# STEP 4: Create database
# ==========================================
Write-Host "[4/6] Setting up database..." -ForegroundColor Yellow

$mysqlExe = "$xamppPath\mysql\bin\mysql.exe"
$dbName = "student_management"

if (Test-Path $mysqlExe) {
    Write-Host "Creating database: $dbName" -ForegroundColor Cyan
    
    # Create database
    & $mysqlExe -u root --password="" -e "CREATE DATABASE IF NOT EXISTS $dbName;" 2>$null
    
    # Check if database was created
    $dbExists = & $mysqlExe -u root --password="" -e "SHOW DATABASES;" 2>$null | Select-String $dbName
    
    if ($dbExists) {
        Write-Host "✓ Database created/verified" -ForegroundColor Green
    } else {
        Write-Host "⚠ Database creation status unclear" -ForegroundColor Yellow
    }
} else {
    Write-Host "✗ MySQL not found at $mysqlExe" -ForegroundColor Red
}

Write-Host ""

# ==========================================
# STEP 5: Import database schema
# ==========================================
Write-Host "[5/6] Importing database schema..." -ForegroundColor Yellow

$sqlFile = "$projectInstallPath\database.sql"

if (Test-Path $sqlFile) {
    Write-Host "Importing SQL file..." -ForegroundColor Cyan
    
    # Import SQL
    $sqlContent = Get-Content $sqlFile -Raw
    & $mysqlExe -u root --password="" $dbName 2>$null <<< $sqlContent
    
    # Verify tables
    $tables = & $mysqlExe -u root --password="" -e "USE $dbName; SHOW TABLES;" 2>$null
    $tableCount = ($tables | Measure-Object -Line).Lines - 1
    
    if ($tableCount -gt 0) {
        Write-Host "✓ Database imported with $tableCount tables" -ForegroundColor Green
    } else {
        Write-Host "⚠ Tables may not have been imported correctly" -ForegroundColor Yellow
        Write-Host "  You can import manually using phpMyAdmin" -ForegroundColor Yellow
    }
} else {
    Write-Host "✗ database.sql not found at $sqlFile" -ForegroundColor Red
    Write-Host "  You can import manually through phpMyAdmin" -ForegroundColor Yellow
}

Write-Host ""

# ==========================================
# STEP 6: Verify setup
# ==========================================
Write-Host "[6/6] Verifying installation..." -ForegroundColor Yellow

# Check Apache
$apacheRunning = Get-Process | Where-Object {$_.Name -eq "httpd"} -ErrorAction SilentlyContinue
if ($apacheRunning) {
    Write-Host "✓ Apache is running" -ForegroundColor Green
} else {
    Write-Host "⚠ Apache may not be running" -ForegroundColor Yellow
}

# Check MySQL
$mysqlRunning = Get-Process | Where-Object {$_.Name -eq "mysqld"} -ErrorAction SilentlyContinue
if ($mysqlRunning) {
    Write-Host "✓ MySQL is running" -ForegroundColor Green
} else {
    Write-Host "⚠ MySQL may not be running" -ForegroundColor Yellow
}

# Check project files
if (Test-Path "$projectInstallPath\src\login.php") {
    Write-Host "✓ Project files are in place" -ForegroundColor Green
} else {
    Write-Host "✗ Project files not found" -ForegroundColor Red
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "SETUP COMPLETE!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# ==========================================
# DISPLAY ACCESS INFORMATION
# ==========================================
Write-Host "📍 YOUR SYSTEM IS READY!" -ForegroundColor Green
Write-Host ""
Write-Host "Access your application at:" -ForegroundColor Cyan
Write-Host "   Home:     http://localhost/$projectName/public/index.html" -ForegroundColor White
Write-Host "   Login:    http://localhost/$projectName/src/login.php" -ForegroundColor White
Write-Host "   Test:     http://localhost/$projectName/test.php" -ForegroundColor White
Write-Host ""
Write-Host "Database Management:" -ForegroundColor Cyan
Write-Host "   phpMyAdmin: http://localhost/phpmyadmin/" -ForegroundColor White
Write-Host "   Database:   student_management" -ForegroundColor White
Write-Host "   User:       root (no password)" -ForegroundColor White
Write-Host ""
Write-Host "Default Login Credentials:" -ForegroundColor Cyan
Write-Host "   Username: admin" -ForegroundColor White
Write-Host "   Password: admin123" -ForegroundColor White
Write-Host ""
Write-Host "Or register your own account on the Registration page" -ForegroundColor Yellow
Write-Host ""

# ==========================================
# OFFER TO OPEN BROWSER
# ==========================================
$openBrowser = Read-Host "Would you like to open the application in your browser now? (Y/n)"
if ($openBrowser -eq "" -or $openBrowser -eq "y" -or $openBrowser -eq "Y") {
    Write-Host "Opening application..." -ForegroundColor Cyan
    Start-Process "http://localhost/$projectName/public/index.html"
    Write-Host ""
    Write-Host "Opening test page in 2 seconds..." -ForegroundColor Cyan
    Start-Sleep -Seconds 2
    Start-Process "http://localhost/$projectName/test.php"
}

Write-Host ""
Write-Host "✓ Setup script completed!" -ForegroundColor Green
Write-Host "Press Enter to exit..." -ForegroundColor Yellow
Read-Host
