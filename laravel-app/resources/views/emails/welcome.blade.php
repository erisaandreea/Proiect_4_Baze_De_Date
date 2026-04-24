<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 500px; margin: auto; }
        h2 { color: #64a19d; }
        p { color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bun venit pe PhotoApp!</h2>
        <p>Te-ai conectat cu succes folosind adresa: <strong>{{ $email }}</strong></p>
        <p>Bucura-te de galeria noastra de fotografii!</p>
        <p style="color: #999; font-size: 12px;">PhotoApp &copy; <?php echo date('Y'); ?></p>
    </div>
</body>
</html>