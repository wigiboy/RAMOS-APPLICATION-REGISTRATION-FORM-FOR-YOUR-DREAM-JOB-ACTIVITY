<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Update_User_Config</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { background-color: #0d1117; color: #c9d1d9; font-family: 'Consolas', monospace; }
		
		/* --- AUTOFILL FIX --- */
		input:-webkit-autofill,
		input:-webkit-autofill:hover, 
		input:-webkit-autofill:focus, 
		input:-webkit-autofill:active {
			-webkit-box-shadow: 0 0 0 30px #0d1117 inset !important;
			-webkit-text-fill-color: #79c0ff !important;
			transition: background-color 5000s ease-in-out 0s;
		}

		.card { 
			background-color: #161b22; 
			border: 1px solid #30363d; 
		}
		
		.card-header {
			background-color: #21262d; 
			color: #d29922; 
			border-bottom: 1px solid #30363d;
		}

		.form-control, .form-select { 
			background-color: #0d1117; 
			border: 1px solid #30363d; 
			color: #79c0ff; /* Neon Blue Text */
		}
		
		.form-control:focus, .form-select:focus {
			background-color: #0d1117;
			color: #fff;
			border-color: #d29922;
			box-shadow: 0 0 0 0.25rem rgba(210, 153, 34, 0.25);
		}

		.btn-warning { background-color: #d29922; border: none; font-weight: bold; color: #000; }
		.btn-outline-secondary { color: #c9d1d9; border-color: #30363d; }
		.btn-outline-secondary:hover { background-color: #30363d; color: #fff; }
	</style>
</head>
<body>
	<?php $getUserByID = getUserByID($pdo, $_GET['id']); ?>
	
	<div class="container mt-5" style="max-width: 600px;">
		<div class="card shadow">
			<div class="card-header">
				<h4 class="mb-0">function <span style="color:#d2a8ff">updateUser</span>(id: <?php echo $_GET['id']; ?>)</h4>
			</div>
			<div class="card-body">
				<form action="handleForms.php?id=<?php echo $_GET['id']; ?>" method="POST">
					<div class="mb-3">
						<label class="form-label text-secondary">First Name</label>
						<input type="text" name="first_name" class="form-control" value="<?php echo $getUserByID['first_name']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">Last Name</label>
						<input type="text" name="last_name" class="form-control" value="<?php echo $getUserByID['last_name']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">Email</label>
						<input type="email" name="email" class="form-control" value="<?php echo $getUserByID['email']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">Gender</label>
						<input type="text" name="gender" class="form-control" value="<?php echo $getUserByID['gender']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">Address</label>
						<input type="text" name="address" class="form-control" value="<?php echo $getUserByID['address']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">State</label>
						<input type="text" name="state" class="form-control" value="<?php echo $getUserByID['state']; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label text-secondary">Nationality</label>
						<input type="text" name="nationality" class="form-control" value="<?php echo $getUserByID['nationality']; ?>">
					</div>
					
					<div class="d-grid gap-2 mt-4">
						<input type="submit" name="editBtn" value="> COMMIT CHANGES" class="btn btn-warning">
						<a href="index.php" class="btn btn-outline-secondary">&lt; RETURN</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</body>
</html>