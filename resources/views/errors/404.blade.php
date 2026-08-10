<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Page introuvable — ClauseScan</title>
        <style>
            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
                background: #F8FAFC;
                color: #1E3A5F;
                text-align: center;
                padding: 24px;
            }
            .card {
                max-width: 480px;
                width: 100%;
            }
            .code {
                font-size: 96px;
                font-weight: 800;
                color: #1E3A5F;
                margin: 0;
                line-height: 1;
            }
            h1 {
                font-size: 20px;
                margin: 16px 0 8px;
            }
            p {
                color: #64748B;
                font-size: 14px;
                margin: 0 0 24px;
            }
            a {
                display: inline-block;
                background: #1E3A5F;
                color: #fff;
                text-decoration: none;
                font-size: 14px;
                font-weight: 600;
                padding: 12px 24px;
                border-radius: 10px;
            }
            a:hover {
                background: #15304F;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <p class="code">404</p>
            <h1>Page introuvable</h1>
            <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
            <a href="{{ url('/') }}">Retour à l'accueil</a>
        </div>
    </body>
</html>