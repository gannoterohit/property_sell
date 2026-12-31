<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>500 · Server Error</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:#FAF9F6;color:#14181F;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        .card{max-width:520px;width:100%;background:#FFFFFF;border:1px solid #E6E2D8;border-top:4px solid #C8A45D;padding:44px 32px;text-align:center}
        .code{font-size:84px;line-height:1;font-weight:900;letter-spacing:-.05em;color:#14181F;margin:0}
        h1{font-size:22px;margin:14px 0 8px;font-weight:800}
        p{font-size:14px;line-height:1.6;color:#5A626E;margin:0 0 26px}
        .actions{display:flex;justify-content:center;gap:10px;flex-wrap:wrap}
        a,button{display:inline-flex;align-items:center;justify-content:center;padding:11px 22px;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;border:1px solid #14181F;transition:.15s}
        .primary{background:#14181F;color:#FAF9F6}
        .primary:hover{background:#1E242D}
        .ghost{background:#FFFFFF;color:#14181F;border-color:#E6E2D8}
        .ghost:hover{background:#FAF9F6}
    </style>
</head>
<body>
    <div class="card">
        <p class="code">500</p>
        <h1>Something went wrong</h1>
        <p>We ran into a temporary server issue. Please try refreshing in a moment or head back to the homepage.</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="primary">Back to Home</a>
            <button type="button" class="ghost" onclick="window.location.reload()">Try Again</button>
        </div>
    </div>
</body>
</html>
