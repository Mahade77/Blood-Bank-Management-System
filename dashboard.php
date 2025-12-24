<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card-stat {
            transition: transform 0.3s;
        }
        .card-stat:hover {
            transform: translateY(-5px);
        }
        .blood-type-card {
            border-left: 5px solid #dc3545;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page">Home</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card card-stat h-100 bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted">Total Donors</h6>
                                <?php
                                $stmt = $pdo->query("SELECT COUNT(*) FROM donors");
                                $count = $stmt->fetchColumn();
                                ?>
                                <h3><?php echo $count; ?></h3>
                            </div>
                            <div class="icon-circle bg-danger text-white">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <a href="donors.php" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-stat h-100 bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted">Available Blood</h6>
                                <?php
                                $stmt = $pdo->query("SELECT SUM(units) FROM blood_inventory WHERE status = 'Available' AND expiry_date >= CURDATE()");
                                $units = $stmt->fetchColumn();
                                ?>
                                <h3><?php echo number_format($units ?? 0, 2); ?> Units</h3>
                            </div>
                            <div class="icon-circle bg-success text-white">
                                <i class="bi bi-droplet-fill"></i>
                            </div>
                        </div>
                        <a href="inventory.php" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-stat h-100 bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted">Recent Donations</h6>
                                <?php
                                $stmt = $pdo->query("SELECT COUNT(*) FROM donation_history WHERE donation_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
                                $recent = $stmt->fetchColumn();
                                ?>
                                <h3><?php echo $recent ?? 0; ?></h3>
                            </div>
                            <div class="icon-circle bg-info text-white">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <a href="donations.php" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Blood Stock Summary -->
            <div class="col-md-8 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard2-pulse"></i> Blood Stock Summary</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Available</th>
                                    <th>Used</th>
                                    <th>Expired</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("CALL GetBloodStock()");
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                            <td><strong>{$row['blood_type']}</strong></td>
                                            <td>{$row['available_units']}</td>
                                            <td>{$row['used_units']}</td>
                                            <td>{$row['expired_units']}</td>
                                            <td><strong>{$row['total_units']}</strong></td>
                                          </tr>";
                                }
                                $stmt->closeCursor();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Donor Statistics -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Donor Statistics</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Total</th>
                                    <th>Male</th>
                                    <th>Female</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("CALL GetDonorStatistics('')");
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                            <td><strong>{$row['blood_type']}</strong></td>
                                            <td>{$row['donors_per_blood_type']}</td>
                                            <td>{$row['male_donors']}</td>
                                            <td>{$row['female_donors']}</td>
                                          </tr>";
                                }
                                $stmt->closeCursor();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Donations</h5>
                            <a href="donations.php" class="btn btn-sm btn-outline-danger">View All</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Donor</th>
                                        <th>Blood Type</th>
                                        <th>Units</th>
                                        <th>Method</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        $stmt = $pdo->query("
                                            SELECT dh.donation_date, dh.blood_type, dh.units, 
                                                   dh.collection_method, d.first_name, d.last_name 
                                            FROM donation_history dh
                                            JOIN donors d ON dh.donor_id = d.donor_id
                                            ORDER BY dh.donation_date DESC 
                                            LIMIT 5
                                        ");
                                        
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<tr>
                                                    <td>".date('M d, Y', strtotime($row['donation_date']))."</td>
                                                    <td>".htmlspecialchars($row['first_name'].' '.$row['last_name'])."</td>
                                                    <td><span class='badge bg-danger'>".htmlspecialchars($row['blood_type'])."</span></td>
                                                    <td>".htmlspecialchars($row['units'])."</td>
                                                    <td>".htmlspecialchars($row['collection_method'] ?? 'Unknown')."</td>
                                                  </tr>";
                                        }
                                    } catch (PDOException $e) {
                                        echo "<tr><td colspan='5' class='error-message'>Error loading recent donations: ".$e->getMessage()."</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>