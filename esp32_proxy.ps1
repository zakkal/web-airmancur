# ESP32 HTTP Proxy for Laravel
# Usage: powershell -File esp32_proxy.ps1 -Method GET -Endpoint "/api/status"
# Usage: powershell -File esp32_proxy.ps1 -Method POST -Endpoint "/api/channel/color" -Body '{"decoder":1,"channel":1,"r":255,"g":0,"b":0}'

param(
    [Parameter(Mandatory=$true)]
    [string]$Method,
    
    [Parameter(Mandatory=$true)]
    [string]$Endpoint,
    
    [Parameter(Mandatory=$false)]
    [string]$Body = ""
)

$esp32Ip = "192.168.1.23"
$uri = "http://$esp32Ip$Endpoint"

try {
    if ($Method -eq "GET") {
        $response = Invoke-RestMethod -Uri $uri -Method Get -TimeoutSec 10
    } elseif ($Method -eq "POST") {
        if ($Body -ne "") {
            $response = Invoke-RestMethod -Uri $uri -Method Post -Body $Body -ContentType "application/json" -TimeoutSec 10
        } else {
            $response = Invoke-RestMethod -Uri $uri -Method Post -TimeoutSec 10
        }
    }
    
    # Output as JSON
    $response | ConvertTo-Json -Compress
    exit 0
    
} catch {
    Write-Error $_.Exception.Message
    exit 1
}
