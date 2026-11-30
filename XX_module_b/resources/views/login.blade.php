<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
</head>
<body>
    <h1>Admin Login</h1>
    
    <form action="/XX_module_b/login" method="POST">
        @csrf 
        
        <label for="passphrase">Passphrase:</label>
        <input type="password" name="passphrase" id="passphrase" required>
        @error('passphrase')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <button type="submit">Login</button>
    </form>
</body>
</html>