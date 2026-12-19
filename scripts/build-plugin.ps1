param(
	[string]$PluginSlug = 'wp-hosting-benchmark',
	[string]$MainFile = 'wp-hosting-benchmark.php',
	[string]$OutputDir = 'dist/build'
)

$ErrorActionPreference = 'Stop'

$repoRoot = Split-Path -Parent $PSScriptRoot
$mainFilePath = Join-Path $repoRoot $MainFile

if (-not (Test-Path -LiteralPath $mainFilePath)) {
	throw "Main plugin file not found: $mainFilePath"
}

$mainFileContent = Get-Content -LiteralPath $mainFilePath -Raw
$versionMatch = [regex]::Match($mainFileContent, '(?m)^[\s\/*#@]*Version:\s*(.+)$')

if (-not $versionMatch.Success) {
	throw "Could not determine plugin version from $MainFile"
}

$version = $versionMatch.Groups[1].Value.Trim()
$outputRoot = Join-Path $repoRoot $OutputDir
if ($PluginSlug -notmatch '^[a-zA-Z0-9_-]+$' -or $version -notmatch '^\d+\.\d+\.\d+$') {
	throw "Invalid plugin slug or version"
}
$workDir = Join-Path $outputRoot (".package." + [guid]::NewGuid().ToString())
$stageRoot = Join-Path $workDir $PluginSlug
$zipPath = Join-Path $outputRoot ("{0}-{1}.zip" -f $PluginSlug, $version)


$includePaths = @(
	$MainFile,
	'readme.txt',
	'uninstall.php',
	'src',
	'languages',
	'LICENSE'
)

New-Item -ItemType Directory -Path $stageRoot -Force | Out-Null

try {
	foreach ($entry in $includePaths) {
		$sourcePath = Join-Path $repoRoot $entry

		if (-not (Test-Path -LiteralPath $sourcePath)) {
			throw "Missing required file: $entry"
		}

		$destinationPath = Join-Path $stageRoot $entry
		$sourceItem = Get-Item -LiteralPath $sourcePath

		if ($sourceItem.PSIsContainer) {
			Copy-Item -LiteralPath $sourcePath -Destination $destinationPath -Recurse -Force
		} else {
			Copy-Item -LiteralPath $sourcePath -Destination $destinationPath -Force
		}
	}

	$temporaryZip = Join-Path $workDir "plugin.zip"

	Add-Type -AssemblyName System.IO.Compression
	Add-Type -AssemblyName System.IO.Compression.FileSystem

	$zipArchive = [System.IO.Compression.ZipFile]::Open($temporaryZip, [System.IO.Compression.ZipArchiveMode]::Create)

	try {
		$files = Get-ChildItem -LiteralPath $stageRoot -Recurse -File

		foreach ($file in $files) {
			$entryName = $file.FullName.Substring($workDir.Length + 1).Replace('\', '/')
			[System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zipArchive, $file.FullName, $entryName, [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
		}
	}
	finally {
		$zipArchive.Dispose()
	}
	Move-Item -LiteralPath $temporaryZip -Destination $zipPath -Force
}
finally {
	Remove-Item -LiteralPath $workDir -Recurse -Force
}

Write-Host "Built archive: $zipPath"
