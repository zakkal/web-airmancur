# Fix UTF-8 BOM in Arduino .ino file
$inputFile = "c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino"
$outputFile = "c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2_fixed.ino"

Write-Host "Reading file without BOM..." -ForegroundColor Yellow

# Read file and detect encoding
$content = Get-Content $inputFile -Raw -Encoding UTF8

# Remove BOM if present (first 3 bytes: EF BB BF)
if ($content.Length -gt 0 -and [int]$content[0] -eq 0xFEFF) {
    Write-Host "BOM detected! Removing..." -ForegroundColor Red
    $content = $content.Substring(1)
}

Write-Host "Writing file without BOM..." -ForegroundColor Yellow

# Write to new file without BOM using ASCII for .ino compatibility
$Utf8NoBomEncoding = New-Object System.Text.UTF8Encoding $False
[System.IO.File]::WriteAllText($outputFile, $content, $Utf8NoBomEncoding)

Write-Host "Done! Fixed file saved as: $outputFile" -ForegroundColor Green
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Cyan
Write-Host "1. Close Arduino IDE if open"
Write-Host "2. Delete the old .ino file"
Write-Host "3. Rename _fixed.ino to .ino"
Write-Host "4. Open in Arduino IDE and compile"
