param(
    [string]$BaseUrl = "http://127.0.0.1:8000"
)

$ErrorActionPreference = "Stop"

function Test-Status {
    param(
        [string]$Name,
        [string]$Method,
        [string]$Path,
        [int]$Expected
    )

    try {
        $response = Invoke-WebRequest -Uri "$BaseUrl$Path" -Method $Method -UseBasicParsing -MaximumRedirection 0
        $status = [int]$response.StatusCode
    } catch {
        $status = [int]$_.Exception.Response.StatusCode.value__
    }

    if ($status -ne $Expected) {
        throw "$Name failed: expected $Expected, got $status"
    }

    Write-Host "[PASS] $Name"
}

Test-Status "GET /login" "GET" "/login" 200
Test-Status "GET /public-patients/create" "GET" "/public-patients/create" 200
Test-Status "GET /health" "GET" "/health" 200
Test-Status "POST /health" "POST" "/health" 405
Test-Status "GET /unknown" "GET" "/unknown" 404

Write-Host "All checks passed."
