<?php
$title = 'Our Locations - QuickBite';
require_once 'layout/header.php'; // Make sure header has $pdo and $restaurantId if needed

// Fetch all active branches for this restaurant
try {
    $stmt = $pdo->prepare("
        SELECT 
            id, branch_name, address_line1, address_line2, city, state, zip_code,
            phone_number, cover_image, email, manager_name, opening_hours,
            seating_capacity, has_drive_thru, is_active, established_date
        FROM branches 
        WHERE restaurant_id = ? AND is_active = 1 
        ORDER BY branch_name ASC
    ");
    // If this is a multi-restaurant system, pass the current restaurant ID
    // For single restaurant site, you can hardcode or get from config
    $stmt->execute([$restaurantId ?? 1]); 
    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $branches = [];
    error_log("Branch fetch error: " . $e->getMessage());
}
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Find Us Near You</h1>
        <p class="lead text-muted">Visit one of our locations for the best dining experience</p>
    </div>

    <?php if (empty($branches)): ?>
        <div class="text-center py-5">
            <i class="fas fa-store fa-4x text-muted mb-4"></i>
            <h3>No branches available yet</h3>
            <p class="text-muted">We're working on opening new locations soon!</p>
        </div>
    <?php else: ?>

        <div class="branches-grid">
    <?php foreach ($branches as $branch): 
        $cover = $branch['cover_image'] && $branch['cover_image'] !== 'default-branch.jpg'
            ? '../uploads/branches/' . htmlspecialchars($branch['cover_image'])
            : '../assets/img/default-branch.jpg';

        $fullAddress = trim(($branch['address_line1'] ?? '') . ' ' . ($branch['address_line2'] ?? '')) . ', ' 
                     . $branch['city'] . ', ' . $branch['state'];
    ?>
        <div class="branch-card">
            <div class="position-relative">
                <img src="<?= $cover ?>" class="branch-cover" alt="<?= htmlspecialchars($branch['branch_name']) ?>">
                <?php if ($branch['has_drive_thru']): ?>
                    <span class="badge-drive-thru">Drive-Thru Available</span>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <h3><?= htmlspecialchars($branch['branch_name']) ?></h3>

                <div class="info-row">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <?= htmlspecialchars($fullAddress) ?><br>
                        <small class="text-muted"><?= htmlspecialchars($branch['zip_code']) ?></small>
                    </div>
                </div>

                <div class="info-row">
                    <i class="fas fa-phone"></i>
                    <a href="tel:<?= htmlspecialchars($branch['phone_number']) ?>">
                        <?= htmlspecialchars($branch['phone_number']) ?>
                    </a>
                </div>

                <?php if ($branch['email']): ?>
                <div class="info-row">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:<?= htmlspecialchars($branch['email']) ?>">
                        <?= htmlspecialchars($branch['email']) ?>
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($branch['opening_hours']): ?>
                <div class="hours-section mt-3">
                    <h6>Opening Hours</h6>
                    <?php 
                    $hours = is_string($branch['opening_hours']) ? json_decode($branch['opening_hours'], true) : $branch['opening_hours'];
                    if (is_array($hours)) {
                        foreach ($hours as $day => $time) {
                            if ($time) echo "<div><strong>" . ucfirst($day) . ":</strong> $time</div>";
                        }
                    } else {
                        echo "<div>" . nl2br(htmlspecialchars($branch['opening_hours'])) . "</div>";
                    }
                    ?>
                </div>
                <?php endif; ?>

                <div class="branch-footer">
                    <span>
                        <?php if ($branch['seating_capacity']): ?>
                            <?= $branch['seating_capacity'] ?> seats
                        <?php endif; ?>
                    </span>
                    <span>Est. <?= date('Y', strtotime($branch['established_date'])) ?></span>
                </div>
            </div>

            <div class="card-footer bg-transparent border-0 p-3">
                <div class="branch-actions">
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($fullAddress) ?>"
                       target="_blank" class="btn btn-directions flex-grow-1">
                        Get Directions
                    </a>
                    <a href="tel:<?= htmlspecialchars($branch['phone_number']) ?>"
                       class="btn btn-call flex-grow-1">
                        Call Branch
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

    <?php endif; ?>

    <!-- Google Maps Embed (Optional - All Branches) -->
    <?php if (count($branches) > 1): ?>
    <div class="mt-5 text-center">
        <h3>View All Locations</h3>
        <div class="ratio ratio-21x9 mt-3">
            <iframe 
                src="https://www.google.com/maps/embed/v1/search?q=QuickBite+<?= urlencode($branches[0]['city']) ?>&key=YOUR_GOOGLE_MAPS_API_KEY"
                allowfullscreen 
                loading="lazy"
                class="rounded shadow">
            </iframe>
        </div>
        <small class="text-muted d-block mt-2">Powered by Google Maps</small>
    </div>
    <?php endif; ?>
</div>

<style>
/* ===== BRANCHES PAGE – MODERN 2025 REDESIGN ===== */

.branch-hero {
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.6)), url('./uploads/banners/') center/cover no-repeat;
    color: white;
    padding: 100px 0 80px;
    text-align: center;
    border-radius: 0 0 30px 30px;
    margin-bottom: -2rem -15px 3rem;
}

.branch-hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    letter-spacing: -1px;
    margin-bottom: 1rem;
    text-shadow: 0 4px 15px rgba(0,0,0,0.4);
}

.branch-hero p {
    font-size: 1.3rem;
    max-width: 700px;
    margin: 0 auto;
    opacity: 0.95;
}

/* Card Container */
.branches-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2rem;
    padding: 1rem 0;
}

/* Glassmorphism Card */
.branch-card {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.branch-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.18);
}

/* Cover Image */
.branch-cover {
    height: 220px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.branch-card:hover .branch-cover {
    transform: scale(1.08);
}

/* Badges */
.badge-drive-thru {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #28a745, #20d66);
    color: white;
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
    z-index: 10;
}

/* Card Body */
.branch-card .card-body {
    padding: 1.75rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.branch-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 1rem;
    line-height: 1.2;
}

/* Info Rows */
.info-row {
    display: flex;
    align-items: center;
    margin-bottom: 0.9rem;
    color: #444;
    font-size: 0.95rem;
}

.info-row i {
    width: 20px;
    color: #0066ff;
    margin-right: 12px;
    font-size: 1.1rem;
}

.info-row a {
    color: #0066ff;
    text-decoration: none;
    font-weight: 500;
}

.info-row a:hover {
    text-decoration: underline;
}

/* Opening Hours */
.hours-section h6 {
    font-size: 1rem;
    font-weight: 600;
    color: #222;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
}

.hours-section .small {
    line-height: 1.6;
    color: #555;
}

.hours-section strong {
    display: inline-block;
    min-width: 80px;
    color: #222;
}

/* Footer Stats */
.branch-footer {
    margin-top: auto;
    padding-top: 1.5rem;
    border-top: 1px dashed #eee;
    display: flex;
    justify-content: space-between;
    font-size: 0.9rem;
    color: #666;
}

/* Buttons */
.branch-actions {
    display: flex;
    gap: 12px;
    margin-top: 1.5rem;
}

.btn-directions {
    background: white;
    color: #0066ff;
    border: 2px solid #0066ff;
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-directions:hover {
    background: #0066ff;
    color: white;
    transform: translateY(-2px);
}

.btn-call {
    background: linear-gradient(135deg, #0066ff, #0052cc);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px 24px;
    font-weight: 600;
    box-shadow: 0 6px 20px rgba(0, 102, 255, 0.3);
    transition: all 0.3s;
}

.btn-call:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 102, 255, 0.4);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 5rem 2rem;
    color: #666;
}

.empty-state i {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    opacity: 0.3;
}

/* Responsive */
@media (max-width: 768px) {
    .branch-hero h1 {
        font-size: 2.5rem;
    }

    .branches-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    .branch-actions {
        flex-direction: column;
    }

    .btn-call, .btn-directions {
        text-align: center;
    }
}
</style>

<?php require_once 'layout/footer.php'; ?>