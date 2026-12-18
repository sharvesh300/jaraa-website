$ErrorActionPreference = 'Stop'

$phpPath = Join-Path $env:SystemDrive 'xampp\php\php.exe'
$adminPath = [System.IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..\storage\admin.json'))
if (-not (Test-Path -LiteralPath $phpPath -PathType Leaf)) {
    throw "PHP CLI was not found at $phpPath."
}
if (-not (Test-Path -LiteralPath $adminPath -PathType Leaf)) {
    throw 'The admin account was not found. Complete the initial admin setup first.'
}

$passwordSecure = $null
$confirmationSecure = $null
$passwordBstr = [IntPtr]::Zero
$confirmationBstr = [IntPtr]::Zero
$password = $null
$confirmation = $null
$process = $null

try {
    $passwordSecure = Read-Host 'Enter a new admin password (12-72 UTF-8 bytes)' -AsSecureString
    $confirmationSecure = Read-Host 'Confirm the new admin password' -AsSecureString
    $passwordBstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($passwordSecure)
    $confirmationBstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($confirmationSecure)
    $password = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordBstr)
    $confirmation = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($confirmationBstr)

    if ($password -cne $confirmation) {
        throw 'The password confirmation does not match.'
    }

    $passwordInput = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($password))
    $confirmationInput = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($confirmation))
    $phpCode = @'
$path = getenv('JARAA_ADMIN_FILE');
$lines = explode(chr(10), stream_get_contents(STDIN));
$password = base64_decode(trim($lines[0] ?? ''), true);
$confirmation = base64_decode(trim($lines[1] ?? ''), true);
if (!is_string($password) || !is_string($confirmation) || strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, 'Choose a password between 12 and 72 UTF-8 bytes.' . PHP_EOL);
    exit(1);
}
if (!hash_equals($password, $confirmation)) {
    fwrite(STDERR, 'The password confirmation does not match.' . PHP_EOL);
    exit(1);
}
$raw = file_get_contents($path);
$admin = $raw === false ? null : json_decode($raw, true);
if (!is_array($admin) || !isset($admin['username'], $admin['passwordHash'])) {
    fwrite(STDERR, 'The admin account file is invalid.' . PHP_EOL);
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
if (!is_string($hash)) {
    fwrite(STDERR, 'Could not hash the new password.' . PHP_EOL);
    exit(1);
}
$admin['passwordHash'] = $hash;
$json = json_encode($admin, JSON_PRETTY_PRINT);
if ($json === false || file_put_contents($path, $json, LOCK_EX) !== strlen($json)) {
    fwrite(STDERR, 'Could not save the new password hash.' . PHP_EOL);
    exit(1);
}
fwrite(STDOUT, 'Admin password reset successfully.' . PHP_EOL);
'@

    $startInfo = New-Object System.Diagnostics.ProcessStartInfo
    $startInfo.FileName = $phpPath
    $startInfo.Arguments = '-r "' + $phpCode + '"'
    $startInfo.WorkingDirectory = $PSScriptRoot
    $startInfo.UseShellExecute = $false
    $startInfo.CreateNoWindow = $true
    $startInfo.RedirectStandardInput = $true
    $startInfo.RedirectStandardOutput = $true
    $startInfo.RedirectStandardError = $true
    $startInfo.EnvironmentVariables['JARAA_ADMIN_FILE'] = $adminPath

    $process = New-Object System.Diagnostics.Process
    $process.StartInfo = $startInfo
    if (-not $process.Start()) {
        throw 'Could not start PHP CLI.'
    }
    $process.StandardInput.WriteLine($passwordInput)
    $process.StandardInput.WriteLine($confirmationInput)
    $process.StandardInput.Close()
    $process.WaitForExit()

    $output = $process.StandardOutput.ReadToEnd()
    $errorOutput = $process.StandardError.ReadToEnd()
    if ($process.ExitCode -ne 0) {
        $message = $errorOutput.Trim()
        if ([string]::IsNullOrWhiteSpace($message)) {
            $message = 'PHP CLI could not reset the password.'
        }
        throw $message
    }
    Write-Output $output.Trim()
}
finally {
    if ($null -ne $process) {
        $process.Dispose()
    }
    if ($passwordBstr -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordBstr)
    }
    if ($confirmationBstr -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($confirmationBstr)
    }
    if ($null -ne $passwordSecure) {
        $passwordSecure.Dispose()
    }
    if ($null -ne $confirmationSecure) {
        $confirmationSecure.Dispose()
    }
    $password = $null
    $confirmation = $null
    $passwordInput = $null
    $confirmationInput = $null
}
