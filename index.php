<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $wasteType = $_POST['waste_type'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    
    $message = "Request submitted! The concerned authority at $location will be notified to collect $wasteType.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waste Collection System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .main-card { background: white; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); max-width: 500px; width: 100%; }
        .card-header-custom { background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%); color: white; padding: 20px; border-radius: 15px 15px 0 0; text-align: center; }
        .btn-custom { background: #56ab2f; color: white; border: none; padding: 12px 30px; border-radius: 8px; width: 100%; font-weight: 600; }
    </style>
</head>
<body>
    <div class="main-card">
        <div class="card-header-custom">
            <h3 class="mb-1">♻️ Waste Collection System</h3>
            <p class="mb-0">Report waste for collection</p>
        </div>
        
        <div class="card-body">
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="Enter collection address" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Waste Type</label>
                    <select name="waste_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="Plastic">Plastic</option>
                        <option value="Paper">Paper</option>
                        <option value="Metal">Metal</option>
                        <option value="Glass">Glass</option>
                        <option value="E-Waste">E-Waste</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Estimated Quantity (kg)</label>
                    <input type="number" name="quantity" class="form-control" placeholder="Enter weight in kg" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Additional details"></textarea>
                </div>
                
                <button type="submit" class="btn btn-custom">Submit Request</button>
            </form>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>