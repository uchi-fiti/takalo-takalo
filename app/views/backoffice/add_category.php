<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Add Category</h1>

        <?php if (!empty($errors ?? [])): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): if (!$e) continue; ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="/backoffice/category/add" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text" name="nom" class="form-control" required value="<?php echo htmlspecialchars($values['nom'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"><?php echo htmlspecialchars($values['description'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Photo (optional)</label>
                <input type="file" name="photo" accept="image/*" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit" style="background-color: #6610f2; border-color: #6610f2;">Save</button>
                <a href="/backoffice" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
