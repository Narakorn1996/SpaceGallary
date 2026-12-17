param(
    [ValidateSet('install','test','serve','hash','export')]
    [string]$Action = 'serve',
    [string]$Image = 'docker-apache-php8:latest'
)
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path "$PSScriptRoot/../..").Path
$mount = @('--rm', '-v', "${root}:/work", '-w', '/work')
switch ($Action) {
    'hash' {
        $secret = Read-Host 'Admin password' -AsSecureString
        if ($secret.Length -eq 0) { throw 'Password required' }
        $OutputEncoding = [Text.UTF8Encoding]::new($false)
        ([System.Net.NetworkCredential]::new('', $secret)).Password | docker run @mount --network none -i --entrypoint php $Image tools/ci4/hash.php
    }
    'install' {
        $temp = 'writable/cache/composer-' + [guid]::NewGuid().ToString('N') + '.phar'
        try {
            docker run @mount --network none --entrypoint cp composer:2 /usr/bin/composer $temp
            if ($LASTEXITCODE -ne 0) { throw 'Cannot obtain Composer' }
            docker run @mount -e COMPOSER_ALLOW_SUPERUSER=1 --entrypoint php $Image $temp install --no-plugins --no-interaction
        } finally {
            $file = Join-Path $root $temp
            if (Test-Path -LiteralPath $file) { Remove-Item -LiteralPath $file }
        }
    }
    'export' { docker run @mount --network none --entrypoint php $Image tools/ci4/export.php }
    'test' {
        docker run @mount --network none --entrypoint sh $Image -c 'mkdir /tmp/site && cp -r app public vendor spark tests composer.json /tmp/site/ && cd /tmp/site && mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar && php tests/smoke.php'
    }
    'serve' {
        docker run @mount -p 127.0.0.1:8080:8080 --entrypoint php $Image -S 0.0.0.0:8080 -t public vendor/codeigniter4/framework/system/rewrite.php
    }
}
if ($LASTEXITCODE -ne 0) { throw "CI4 $Action failed" }
