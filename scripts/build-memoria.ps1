# Concatena capítulos de la memoria en un único Markdown para exportar a PDF.
# Uso: .\scripts\build-memoria.ps1

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
$memoria = Join-Path $root "docs\memoria"
$capitulos = Join-Path $memoria "capitulos"
$out = Join-Path $memoria "_memoria-entrega.md"
$portadaPath = Join-Path $memoria "portada.md"

$utf8 = [System.Text.UTF8Encoding]::new($false)

function Clean-ForDelivery {
    param([string]$text)
    $text = [regex]::Replace($text, '<!--[\s\S]*?-->\s*', '')
    $text = [regex]::Replace($text, '(?ms)^```mermaid\r?\n[\s\S]*?^```\r?\n?', '')
    return $text.TrimEnd()
}

$portada = if (Test-Path $portadaPath) {
    [System.IO.File]::ReadAllText($portadaPath, $utf8).TrimEnd() + "`n`n"
} else {
    "# JobTrack`n`n"
}

$chapters = @(
    "tabla-ilustraciones.md",
    "resumen.md",
    "herramientas.md",
    "proyecto.md",
    "viabilidad.md",
    "gantt.md",
    "desarrollo-intro.md",
    "sprint-01.md",
    "sprint-02.md",
    "sprint-03.md",
    "sprint-04.md",
    "sprint-05.md",
    "sprint-06.md",
    "conclusion.md",
    "mejoras.md",
    "bibliografia.md",
    "anexos.md"
)

$sb = [System.Text.StringBuilder]::new()
[void]$sb.Append($portada)

foreach ($file in $chapters) {
    $path = Join-Path $capitulos $file
    if (-not (Test-Path $path)) {
        Write-Warning "No encontrado: $file"
        continue
    }
    $content = Clean-ForDelivery ([System.IO.File]::ReadAllText($path, $utf8))
    $content = $content -replace '\.\./imagenes/', 'imagenes/'
    [void]$sb.AppendLine($content)
    [void]$sb.AppendLine("")
    [void]$sb.AppendLine('<div style="page-break-after: always;"></div>')
    [void]$sb.AppendLine("")
}

[System.IO.File]::WriteAllText($out, $sb.ToString(), $utf8)
Write-Host "Generado: $out"
Write-Host "Siguiente paso: abrir _memoria-entrega.md -> Markdown PDF: Export (pdf)"
