<?php
/**
 * Confirm exchange view
 * Expects: $object_from (array), $object_to (array)
 */
?>
<!doctype html>
<html lang="en">
<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Confirm Exchange</title>
		<link rel="stylesheet" href="/css/bootstrap.min.css">
		<style>
				body { background: #f8f9fa; padding: 48px 16px; }
				.exchange-card { max-width: 920px; margin: 0 auto; }
				.obj-card { min-height: 220px; }
				.small-muted { color: #6c757d; font-size: .95rem; }
		</style>
</head>
<body>

<div class="exchange-card">
	<div class="card shadow-sm">
		<div class="card-body">
			<h4 class="card-title text-center mb-4">Confirm Exchange</h4>

			<div class="row g-3">
				<div class="col-md-6">
					<div class="card obj-card">
						<div class="card-body">
							<h6 class="text-muted">Offering</h6>
							<?php if (!empty($object_from)): ?>
								<h5 class="mt-2"><?php echo htmlspecialchars($object_from['nom'] ?? ''); ?></h5>
								<p class="small-muted"><?php echo htmlspecialchars($object_from['description'] ?? ''); ?></p>
								<p class="mb-0"><strong>Category:</strong> <?php echo htmlspecialchars($object_from['category_name'] ?? ($object_from['category_id'] ?? '')); ?></p>
							<?php else: ?>
								<p class="text-danger">No object selected.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<div class="col-md-6">
					<div class="card obj-card">
						<div class="card-body">
							<h6 class="text-muted">Requested</h6>
							<?php if (!empty($object_to)): ?>
								<h5 class="mt-2"><?php echo htmlspecialchars($object_to['nom'] ?? ''); ?></h5>
								<p class="small-muted"><?php echo htmlspecialchars($object_to['description'] ?? ''); ?></p>
								<p class="mb-0"><strong>Category:</strong> <?php echo htmlspecialchars($object_to['category_name'] ?? ($object_to['category_id'] ?? '')); ?></p>
							<?php else: ?>
								<p class="text-danger">No object selected.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

			<div class="d-flex justify-content-center mt-4">
				<form method="post" action="/exchanges/confirm">
					<input type="hidden" name="object_from" value="<?php echo htmlspecialchars($object_from['id'] ?? ''); ?>">
					<input type="hidden" name="object_to"   value="<?php echo htmlspecialchars($object_to['id'] ?? ''); ?>">
					<button type="submit" class="btn btn-primary btn-lg">Confirm Exchange</button>
				</form>
			</div>

		</div>
	</div>
</div>

</body>
</html>