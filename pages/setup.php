<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>KnowHub setup needed</title>
        <link rel="stylesheet" href="assets/css/style.css" />
    </head>
    <body class="setup-page">
        <main class="setup-card">
            <div class="brand-mark">K</div>
            <p class="eyebrow">One quick setup step</p>
            <h1>Connect your database</h1>
            <p>
                KnowHub needs its database tables before it can start. For a fresh setup, import
                <code>database/schema.sql</code> and then <code>database/seed.sql</code>. For an existing
                KnowHub database, apply the data-preserving migrations listed below instead.
            </p>
            <ol>
                <li>Start Apache and MySQL in XAMPP.</li>
                <li>For a new database, import <code>database/schema.sql</code>, then <code>database/seed.sql</code>.</li>
                <li>For a database without the social features, apply <code>database/migrate-social-features.sql</code> once, followed by <code>database/migrate-community-safety.sql</code>.</li>
                <li>Then apply <code>database/migrate-communities.sql</code> once, followed by <code>database/migrate-community-invitations.sql</code> once. These migrations preserve existing content.</li>
                <li>Check <code>config/config.php</code> for your database credentials.</li>
            </ol>
            <a class="button button-primary" href="README.md">Open setup guide</a>
        </main>
    </body>
</html>
