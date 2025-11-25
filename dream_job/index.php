<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dev_Registry_v1.0</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		:root {
			--bg-dark: #0d1117;
			--card-dark: #161b22;
			--border-color: #30363d;
			--text-main: #c9d1d9;
			--accent-blue: #58a6ff;
			--accent-green: #238636;
		}
		
		/* --- AUTOFILL FIX --- */
		input:-webkit-autofill,
		input:-webkit-autofill:hover, 
		input:-webkit-autofill:focus, 
		input:-webkit-autofill:active {
			-webkit-box-shadow: 0 0 0 30px var(--bg-dark) inset !important;
			-webkit-text-fill-color: #79c0ff !important;
			transition: background-color 5000s ease-in-out 0s;
		}

		body {
			background-color: var(--bg-dark);
			color: var(--text-main);
			font-family: 'Consolas', 'Courier New', monospace;
		}
		h1, h3 { color: var(--accent-blue); text-shadow: 0px 0px 10px rgba(88, 166, 255, 0.2); }
		
		.card {
			background-color: var(--card-dark);
			border: 1px solid var(--border-color);
		}
		
		.form-control, .form-select {
			background-color: var(--bg-dark);
			border: 1px solid var(--border-color);
			color: #79c0ff;
			font-family: 'Consolas', monospace;
		}
		.form-control:focus, .form-select:focus {
			background-color: var(--bg-dark);
			border-color: var(--accent-blue);
			color: #fff;
			box-shadow: 0 0 0 0.25rem rgba(88, 166, 255, 0.25);
		}
		
		.btn-primary {
			background-color: var(--accent-green);
			border: none;
			font-weight: bold;
			letter-spacing: 1px;
		}
		.btn-primary:hover { background-color: #2ea043; }
		
		.table {
			margin-bottom: 0;
			border-color: var(--border-color);
		}
		.table th, .table td {
			background-color: var(--card-dark); 
			color: var(--text-main);            
			border-bottom: 1px solid var(--border-color);
		}
		.table-head-custom th {
			background-color: #21262d !important; 
			color: var(--accent-blue) !important;
		}
		tr:hover td { 
			background-color: #21262d !important; 
			color: #fff !important;
		}
	</style>
</head>
<body>

	<div class="container mt-5">
		<h1 class="text-center mb-4">&lt;Software_Engineer_Registry /&gt;</h1>
		
		<div class="card shadow-lg mb-5">
			<div class="card-body p-4">
				<h5 class="card-title mb-3" style="color: #8b949e;">// Add New System User</h5>
				<form action="handleForms.php" method="POST" class="row g-3">
					<div class="col-md-6">
						<label class="form-label text-secondary">var <span style="color:#ff7b72">firstName</span></label>
						<input type="text" name="first_name" class="form-control" placeholder="Enter first name..." required>
					</div>
					<div class="col-md-6">
						<label class="form-label text-secondary">var <span style="color:#ff7b72">lastName</span></label>
						<input type="text" name="last_name" class="form-control" placeholder="Enter last name..." required>
					</div>
					<div class="col-md-6">
						<label class="form-label text-secondary">const <span style="color:#d2a8ff">email</span></label>
						<input type="email" name="email" class="form-control" placeholder="email@example.com" required>
					</div>
					<div class="col-md-6">
						<label class="form-label text-secondary">let <span style="color:#d2a8ff">gender</span></label>
						<select name="gender" class="form-select" required>
                            <option value="" disabled selected>Select a gender</option>
							<option value="Male">Male</option>
							<option value="Female">Female</option>
							<option value="Other">Other</option>
						</select>
					</div>
					<div class="col-12">
						<label class="form-label text-secondary">string <span style="color:#a5d6ff">address</span></label>
						<input type="text" name="address" class="form-control" placeholder="1234 Main St" required>
					</div>
					<div class="col-md-6">
						<label class="form-label text-secondary">string <span style="color:#a5d6ff">state</span></label>
						<input type="text" name="state" class="form-control" required>
					</div>
					<div class="col-md-6">
						<label class="form-label text-secondary">string <span style="color:#a5d6ff">nationality</span></label>
						<input type="text" name="nationality" class="form-control" required>
					</div>
					<div class="col-12 text-end mt-4">
						<input type="submit" name="insertBtn" value="> EXECUTE REGISTRATION" class="btn btn-primary">
					</div>
				</form>
			</div>
		</div>

		<h3 class="mb-3" style="border-bottom: 2px solid #30363d; padding-bottom: 10px;">> System_Logs (View Users)</h3>
		
		<div class="table-responsive card shadow-lg p-0" style="border: 1px solid #30363d;">
			<table class="table table-hover mb-0">
				<thead class="table-head-custom">
					<tr>
						<th>#ID</th>
						<th>First_Name</th>
						<th>Last_Name</th>
						<th>Email</th>
						<th>Gender</th>
						<th>Address</th>
						<th>State</th>
						<th>Nationality</th>
						<th>Date_Added</th>
						<th>Functions</th>
					</tr>
				</thead>
				<tbody>
					<?php $seeAllUser = getAllUsers($pdo); ?>
					<?php foreach ($seeAllUser as $row) { ?>
					<tr>
						<td style="color: #ff7b72;"><?php echo $row['id']; ?></td>
						<td><?php echo $row['first_name']; ?></td>
						<td><?php echo $row['last_name']; ?></td>
						<td><?php echo $row['email']; ?></td>
						<td><?php echo $row['gender']; ?></td>
						<td><?php echo $row['address']; ?></td>
						<td><?php echo $row['state']; ?></td>
						<td><?php echo $row['nationality']; ?></td>
						<td style="font-size: 0.85em; color: #8b949e;"><?php echo $row['date_added']; ?></td>
						<td>
							<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm" style="border-radius: 0;">Edit()</a>
							<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" style="border-radius: 0;">Delete()</a>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>

</body>
</html>