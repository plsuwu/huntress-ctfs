
$Username = "phisher@4rhdc6.onmicrosoft.com"
$Password = "PhishingAllTheTime19273!!" | ConvertTo-SecureString -AsPlainText -Force

$Credential = New-Object System.Management.Automation.PSCredential($Username, $Password)

# Write-Host $Credential -All
Write-Host $Password

# Connect-MgGraph -Credential $Credential -TenantId "05985beb-42bc-4c24-bf49-c1730a825406"
# $messages = Get-MgUserMessage -UserId "test@4rhdc6.onmicrosoft.com" -All

