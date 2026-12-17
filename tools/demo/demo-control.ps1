param(
    [Parameter(Mandatory = $true)]
    [ValidateSet('start', 'start-admin', 'stop', 'check')]
    [string]$Action,

    [int]$Port = 8765,
    [switch]$NoBrowser,
    [switch]$NonInteractive
)

$ErrorActionPreference = 'Stop'

$ProjectId = 'THE-SPACE-GALLERY'
$ProjectName = 'The Space'
$HostIp = '127.0.0.1'
$ScriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$ProjectRoot = (Resolve-Path (Join-Path $ScriptDir '..\..')).Path
$RuntimeDir = Join-Path $ScriptDir '.runtime'
$DocRoot = Join-Path $RuntimeDir 'site'
$PidFile = Join-Path $RuntimeDir 'demo-server.json'
$OutLog = Join-Path $RuntimeDir 'demo-server.out.log'
$ErrLog = Join-Path $RuntimeDir 'demo-server.err.log'

function Ensure-RuntimeDir {
    if (-not (Test-Path $RuntimeDir)) {
        New-Item -ItemType Directory -Path $RuntimeDir -Force | Out-Null
    }
}

function Test-PortListening([int]$CheckPort) {
    try {
        $conns = Get-NetTCPConnection -LocalPort $CheckPort -State Listen -ErrorAction SilentlyContinue
        if ($conns) { return $true }
    } catch {}
    $client = New-Object System.Net.Sockets.TcpClient
    try {
        $iar = $client.BeginConnect($HostIp, $CheckPort, $null, $null)
        $ok = $iar.AsyncWaitHandle.WaitOne(250, $false)
        if ($ok -and $client.Connected) {
            $client.EndConnect($iar)
            return $true
        }
        return $false
    } catch {
        return $false
    } finally {
        $client.Close()
    }
}

function Find-FreePort([int]$StartPort) {
    for ($p = $StartPort; $p -le ($StartPort + 20); $p++) {
        if (-not (Test-PortListening $p)) {
            return $p
        }
    }
    return $null
}

function Test-SpaceGalleryHttp([int]$CheckPort) {
    $url = "http://${HostIp}:${CheckPort}/index.html"
    try {
        $resp = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 3
        $isSpace = ($resp.StatusCode -eq 200) -and ($resp.Content -match 'THE SPACE' -or $resp.Content -match 'The Space')
        return @{
            Reachable = $true
            StatusCode = [int]$resp.StatusCode
            IsSpaceGallery = [bool]$isSpace
            Url = $url
        }
    } catch {
        return @{
            Reachable = $false
            StatusCode = 0
            IsSpaceGallery = $false
            Url = $url
        }
    }
}

function Get-DemoState {
    if (-not (Test-Path $PidFile)) {
        return $null
    }
    try {
        return (Get-Content $PidFile -Raw | ConvertFrom-Json)
    } catch {
        return $null
    }
}

function Test-DemoProcessAlive($State) {
    if (-not $State -or -not $State.pid) { return $false }
    $proc = Get-Process -Id ([int]$State.pid) -ErrorAction SilentlyContinue
    if (-not $proc) { return $false }
    try {
        $cim = Get-CimInstance Win32_Process -Filter "ProcessId=$($State.pid)" -ErrorAction SilentlyContinue
        if ($cim -and $cim.CommandLine) {
            return ($cim.CommandLine -match 'demo-server\.py' -or $cim.CommandLine -match 'http\.server' -or $cim.CommandLine -match '127\.0\.0\.1:')
        }
    } catch {}
    return $true
}

function Select-Runtime {
    $py = Get-Command python -ErrorAction SilentlyContinue
    if ($py) {
        try {
            $ver = (& $py.Source --version 2>&1) -join ' '
            if ($LASTEXITCODE -eq 0 -and $ver -match 'Python') {
                return @{ Name = $ver.Trim(); Kind = 'python'; Exe = $py.Source }
            }
        } catch {}
    }
    $php = Get-Command php -ErrorAction SilentlyContinue
    if ($php) {
        try {
            $ver = (& $php.Source -v 2>&1 | Select-Object -First 1) -join ' '
            if ($LASTEXITCODE -eq 0 -and $ver -match 'PHP') {
                return @{ Name = $ver.Trim(); Kind = 'php'; Exe = $php.Source }
            }
        } catch {}
    }
    return $null
}

function Remove-StalePidFile {
    if (Test-Path $PidFile) {
        Remove-Item $PidFile -Force -ErrorAction SilentlyContinue
    }
}

switch ($Action) {
    { $_ -in @('start', 'start-admin') } {
        $isAdminLaunch = ($Action -eq 'start-admin')
        $targetPath = if ($isAdminLaunch) { '/backend/adminsetting.html' } else { '/index.html' }

        & (Join-Path $ScriptDir 'export-static.ps1')

        $state = Get-DemoState
        if ($state -and (Test-DemoProcessAlive $state)) {
            $probe = Test-SpaceGalleryHttp ([int]$state.port)
            if ($probe.IsSpaceGallery) {
                $openUrl = "http://${HostIp}:$($state.port)${targetPath}"
                Write-Host "============================================================" -ForegroundColor Cyan
                Write-Host "  $ProjectName ($ProjectId) - Demo Server Already Running" -ForegroundColor Green
                Write-Host "============================================================" -ForegroundColor Cyan
                Write-Host "  Runtime    : $($state.runtime)"
                Write-Host "  PID        : $($state.pid)"
                Write-Host "  Public URL : http://${HostIp}:$($state.port)/index.html"
                Write-Host "  Admin URL  : http://${HostIp}:$($state.port)/backend/adminsetting.html"
                Write-Host "  Opening    : $openUrl"
                Write-Host "============================================================"
                if (-not $NoBrowser) {
                    Start-Process $openUrl
                }
                exit 0
            }
        } else {
            Remove-StalePidFile
        }

        $rt = Select-Runtime
        if (-not $rt) {
            Write-Host "[ERROR] No supported local runtime found (Python 3 or PHP)." -ForegroundColor Red
            Write-Host "Please install Python 3 (recommended) or PHP, then run START-DEMO.bat again."
            exit 1
        }

        $targetPort = $Port
        if (Test-PortListening $targetPort) {
            $probe = Test-SpaceGalleryHttp $targetPort
            if ($probe.IsSpaceGallery) {
                $openUrl = "http://${HostIp}:${targetPort}${targetPath}"
                Write-Host "[INFO] $ProjectName Demo Server is already responding on $HostIp`:$targetPort." -ForegroundColor Yellow
                if (-not $NoBrowser) {
                    Start-Process $openUrl
                }
                exit 0
            }
            $altPort = Find-FreePort ($targetPort + 1)
            Write-Host "[WARNING] Port $targetPort is already in use by another application." -ForegroundColor Yellow
            if (-not $altPort) {
                Write-Host "[ERROR] Could not find an available fallback port." -ForegroundColor Red
                exit 1
            }
            Write-Host "Suggested alternative port: $altPort"
            if ($NonInteractive) {
                $targetPort = $altPort
            } else {
                $ans = Read-Host "Start demo on port $altPort instead? [Y/n]"
                if ($ans -and $ans.Trim().ToLower() -eq 'n') {
                    Write-Host "Cancelled. No other application was modified."
                    exit 1
                }
                $targetPort = $altPort
            }
        }

        Ensure-RuntimeDir
        $serverScript = Join-Path $ScriptDir 'demo-server.py'
        if ($rt.Kind -eq 'python' -and (Test-Path $serverScript)) {
            $argList = @("`"$serverScript`"", '--host', $HostIp, '--port', "$targetPort", '--project-root', "`"$DocRoot`"")
        } elseif ($rt.Kind -eq 'python') {
            $argList = @('-m', 'http.server', "$targetPort", '--bind', $HostIp)
        } else {
            $argList = @('-S', "${HostIp}:${targetPort}")
        }

        $proc = Start-Process -FilePath $rt.Exe -ArgumentList $argList -WorkingDirectory $DocRoot -WindowStyle Hidden -RedirectStandardOutput $OutLog -RedirectStandardError $ErrLog -PassThru

        $ready = $false
        $probeResult = $null
        for ($i = 0; $i -lt 20; $i++) {
            Start-Sleep -Milliseconds 250
            if ($proc.HasExited) { break }
            $probeResult = Test-SpaceGalleryHttp $targetPort
            if ($probeResult.IsSpaceGallery) {
                $ready = $true
                break
            }
        }

        if (-not $ready) {
            Write-Host "[ERROR] Failed to start $ProjectName Demo Server on ${HostIp}:${targetPort}." -ForegroundColor Red
            if (-not $proc.HasExited) {
                Stop-Process -Id $proc.Id -Force -ErrorAction SilentlyContinue
            }
            if (Test-Path $ErrLog) {
                Get-Content $ErrLog -Tail 10
            }
            exit 1
        }

        $publicUrl = $probeResult.Url
        $adminUrl = "http://${HostIp}:${targetPort}/backend/adminsetting.html"
        $openUrl = if ($isAdminLaunch) { $adminUrl } else { $publicUrl }

        $meta = [ordered]@{
            projectId = $ProjectId
            projectName = $ProjectName
            pid = $proc.Id
            runtime = $rt.Name
            host = $HostIp
            port = $targetPort
            documentRoot = $DocRoot
            url = $publicUrl
            adminUrl = $adminUrl
            startedAt = (Get-Date).ToString('o')
        }
        $meta | ConvertTo-Json | Set-Content -Path $PidFile -Encoding UTF8

        Write-Host "============================================================" -ForegroundColor Cyan
        Write-Host "  $ProjectName ($ProjectId) - Client Demo Ready" -ForegroundColor Green
        Write-Host "============================================================" -ForegroundColor Cyan
        Write-Host "  Runtime       : $($rt.Name)"
        Write-Host "  Process ID    : $($proc.Id)"
        Write-Host "  Document Root : $DocRoot"
        Write-Host "  Public URL    : $publicUrl"
        Write-Host "  Admin URL     : $adminUrl"
        Write-Host "  Opening       : $openUrl"
        Write-Host "  Stop Server   : Double-click STOP-DEMO.bat"
        Write-Host "============================================================"

        if (-not $NoBrowser) {
            Start-Process $openUrl
        }
        exit 0
    }

    'stop' {
        $state = Get-DemoState
        if (-not $state) {
            Write-Host "Demo server is not running."
            exit 0
        }

        if ($state.projectId -ne $ProjectId) {
            Write-Host "[ERROR] PID file does not belong to $ProjectId. Refusing to stop process." -ForegroundColor Red
            exit 1
        }

        if (Test-DemoProcessAlive $state) {
            Stop-Process -Id ([int]$state.pid) -Force -ErrorAction Stop
            Start-Sleep -Milliseconds 250
            Write-Host "Stopped $ProjectName Demo Server (PID: $($state.pid), Port: $($state.port))." -ForegroundColor Green
        } else {
            Write-Host "Demo server is not running (cleaned up stale PID $($state.pid))."
        }

        Remove-StalePidFile
        exit 0
    }

    'check' {
        $state = Get-DemoState
        $alive = $false
        $probe = $null
        if ($state) {
            $alive = Test-DemoProcessAlive $state
            if ($alive) {
                $probe = Test-SpaceGalleryHttp ([int]$state.port)
            }
        }

        $statusText = if ($alive -and $probe -and $probe.IsSpaceGallery) { 'Running' } else { 'Stopped' }
        Write-Host "============================================================" -ForegroundColor Cyan
        Write-Host "  Project Name         : $ProjectName ($ProjectId)"
        Write-Host "  Server Status        : $statusText"
        if ($state -and $alive) {
            Write-Host "  Runtime              : $($state.runtime)"
            Write-Host "  Process ID           : $($state.pid)"
            Write-Host "  Host                 : $($state.host)"
            Write-Host "  Port                 : $($state.port)"
            Write-Host "  Demo URL             : $($state.url)"
            Write-Host "  Admin Demo URL       : http://$($state.host):$($state.port)/backend/adminsetting.html"
            if ($probe) {
                Write-Host "  HTTP Response Status : $($probe.StatusCode) (Verified SpaceGallary: $($probe.IsSpaceGallery))"
            }
        } else {
            Write-Host "  Host                 : $HostIp"
            Write-Host "  Port                 : $Port"
            Write-Host "  Demo URL             : http://${HostIp}:${Port}/index.html"
            Write-Host "  HTTP Response Status : N/A (Not Running)"
        }
        Write-Host "============================================================"
        exit 0
    }
}
