<?php
require 'connect.php';
	$stmt = $pdo->query("SELECT * FROM work");
    $users = $stmt->fetchAll();
?>
 
<html>
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="style.css">
	<title>Some Page</title>
</head>
 
<body>
 
	<div class="main-form">
	<h1>Form</h1>
	<form method="POST">
		
        <label>Enter petName:<input type="text" name="petName"></label><br><br>
        <label>Enter species:<input type="text" name="species"></label><br><br>
        <select id="species" name="species">
          <option value="Dog">Dog</option>
          <option value="Cat">Cat</option>
          <option value="Rat">Rat</option>
          <option value="Tiger">Tiger</option>
        </select>
         

		<button type="submit">Submit</button>
	</form>

</div>
	<div class="cards-container">
<?php if (empty($users)): ?>
        <p>No users found.</p>
    <?php else: ?>
                <?php foreach ($users as $user): ?>
                	
                	<div class="card">
                        <p><?= htmlspecialchars($petName['bruno']) ?></p>
                      	<p><?= htmlspecialchars($species['dog']) ?></p>
                        <p><?= htmlspecialchars($species['Cat']) ?></p>
                        <p><?= htmlspecialchars($species['Rat']) ?></p>
                     
                        
                </div>
                <?php endforeach; ?>
<?php endif; ?>
</div>
 
</body>
</html>