<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Delete_User</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { background-color: #0d1117; color: #c9d1d9; font-family: 'Consolas', monospace; }
		
		.card { 
			background-color: #161b22; 
			border: 1px solid #ff7b72; 
		}
		
		.card-body {
			color: #c9d1d9;
		}

		.delete-alert {
			background-color: #21262d; 
			border-left: 5px solid #ff7b72;
			color: #e6edf3; /* Bright text */
			padding: 20px;
			border-radius: 5px;
		}

		.btn-danger { background-color: #da3633; border: none; }
		.btn-secondary { background-color: #30363d; border: none; color: #c9d1d9; }
	</style>
</head>
<body>
	<?php $getUserByID = getUserByID($pdo, $_GET['id']); ?>
	
	<div class="container mt-5" style="max-width: 600px;">
		<div class="card shadow-lg">
			<div class="card-header text-center" style="background-color: #3e1f1f; color: #ff7b72; border-bottom: 1px solid #ff7b72;">
				<h4 class="mb-0">⚠️ CAUTION: DESTRUCTIVE ACTION</h4>
			</div>
			<div class="card-body">
				<h5 class="text-center mb-4">Are you sure you want to delete this record?</h5>
				
				<div class="delete-alert mb-4">
					<p><strong>User:</strong> <?php echo $getUserByID['first_name'] . " " . $getUserByID['last_name']; ?></p>
					<p><strong>Role:</strong> Software Engineer</p>
					<p><strong>Email:</strong> <?php echo $getUserByID['email']; ?></p>
				</div>

				<div class="d-flex justify-content-end gap-2">
					<a href="index.php" class="btn btn-secondary">Cancel</a>
					<form action="handleForms.php?id=<?php echo $_GET['id']; ?>" method="POST">
						<input type="submit" name="deleteBtn" value="> CONFIRM DELETION" class="btn btn-danger">
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>