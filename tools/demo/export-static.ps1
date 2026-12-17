$ErrorActionPreference = 'Stop'
$root = (Resolve-Path "$PSScriptRoot/../..").Path
$php = Get-Command php -ErrorAction SilentlyContinue
if ($php -and (& $php.Source -r 'echo PHP_VERSION_ID;') -ge 80200 -and ((& $php.Source -m) -contains 'intl')) {
    & $php.Source "$root/tools/ci4/export.php"
} else {
    & "$root/tools/ci4/site.ps1" export
}
if ($LASTEXITCODE -ne 0) { throw 'CI4 demo export failed' }