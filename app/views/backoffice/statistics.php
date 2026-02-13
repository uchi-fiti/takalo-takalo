<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Backoffice - Statistics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.stat-card{min-width:180px}</style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Statistics</h1>
            <a href="/backoffice" class="btn btn-secondary">Back</a>
        </div>

        <?php $d = $data ?? ['users'=>0,'exchanges'=>0,'objects'=>0]; ?>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card p-3 stat-card">
                    <h5 class="mb-1">Registered users</h5>
                    <p class="display-6 mb-0"><?php echo intval($d['users']); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 stat-card">
                    <h5 class="mb-1">Successful exchanges</h5>
                    <p class="display-6 mb-0"><?php echo intval($d['exchanges']); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 stat-card">
                    <h5 class="mb-1">Registered objects</h5>
                    <p class="display-6 mb-0"><?php echo intval($d['objects']); ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
