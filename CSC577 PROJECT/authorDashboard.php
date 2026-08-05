<?php
require_once 'database.php';
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Author';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$novels = [];
$top_wishlisted = [];
$read_stats = [];

if ($user_id) {
    // Get top 3 most wishlisted novels by this author
    $sql = "SELECT n.novel_id, n.title, n.genre, n.status, n.cover_image, COUNT(w.bookmarkid) as wishlist_count 
            FROM novel n 
            LEFT JOIN bookmarks w ON n.novel_id = w.novel_id 
            WHERE n.user_id = ? 
            GROUP BY n.novel_id 
            ORDER BY wishlist_count DESC, n.upload_date DESC 
            LIMIT 3";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $top_wishlisted[] = $row;
    }
    $stmt->close();
    
    // Get read statistics for pie chart (only novels with reads > 0)
    $sql = "SELECT n.novel_id, n.title, COUNT(w.bookmarkid) as wishlist_count, 
            n.novel_reads as read_count
            FROM novel n 
            LEFT JOIN bookmarks w ON n.novel_id = w.novel_id 
            WHERE n.user_id = ? AND n.novel_reads > 0
            GROUP BY n.novel_id, n.title, n.novel_reads
            ORDER BY read_count DESC, wishlist_count DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $read_stats[] = [
            'title' => $row['title'],
            'reads' => $row['read_count'],
            'wishlists' => $row['wishlist_count']
        ];
    }
    $stmt->close();
    
    // Get all novels by this author
    $stmt = $conn->prepare("SELECT novel_id, title, genre, status, cover_image FROM novel WHERE user_id = ? ORDER BY upload_date DESC");
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $novels[] = $row;
    }
    $stmt->close();
}
?>
<link rel="stylesheet" href="style.css">
<style>
.dashboard-container {
    width: 100%;
    max-width: 1400px;
    margin: 32px auto 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    padding: 0 24px;
    box-sizing: border-box;
}
.left-section {
    background: #fff0f6;
    border: 1.5px solid #f8bbd0;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(248, 187, 208, 0.15);
}
.right-section {
    background: #fff0f6;
    border: 1.5px solid #f8bbd0;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(248, 187, 208, 0.15);
    display: flex;
    flex-direction: column;
    align-items: center;
}
.top-wishlisted h3 {
    color: #ad1457;
    text-align: center;
    margin-bottom: 24px;
    font-size: 1.4em;
    font-weight: 700;
}
.top-novels-grid {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.top-novel-card {
    background: #fff;
    border: 1.5px solid #f8bbd0;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: box-shadow 0.2s, border 0.2s;
}
.top-novel-card:hover {
    box-shadow: 0 4px 12px rgba(173, 20, 87, 0.1);
    border: 2px solid #ad1457;
}
.wishlist-badge {
    background: #ad1457;
    color: #fff;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.8em;
    font-weight: 600;
    margin-left: auto;
}
.pie-chart-container {
    width: 300px;
    height: 300px;
    position: relative;
    margin: 20px 0;
}
.pie-chart {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    position: relative;
    overflow: hidden;
}
.pie-segment {
    position: absolute;
    width: 50%;
    height: 50%;
    transform-origin: 100% 100%;
    cursor: pointer;
    transition: all 0.3s ease;
}
.pie-segment:hover {
    transform: scale(1.05);
    z-index: 10;
}
.chart-legend {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-width: 250px;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9em;
    color: #ad1457;
}
.legend-color {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.tooltip {
    position: absolute;
    background: rgba(173, 20, 87, 0.9);
    color: white;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 0.9em;
    pointer-events: none;
    z-index: 1000;
    display: none;
}
</style>
<?php include 'authorTopbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 1400px; box-sizing: border-box;">
        <h2 style="text-align:center;">Welcome, Author <?php echo htmlspecialchars($username); ?>!</h2>
        
        <div class="dashboard-container">
            <!-- Left Section - Top Wishlisted Novels -->
            <div class="left-section">
                <?php if (!empty($top_wishlisted)): ?>
                <div class="top-wishlisted">
                    <h3>Top 3 Most Wishlisted Novels</h3>
                    <div class="top-novels-grid">
                        <?php foreach ($top_wishlisted as $novel): ?>
                            <div class="top-novel-card">
                                <?php if (!empty($novel['cover_image'])): ?>
                                    <img src="getImage.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" alt="Cover" style="width:50px; height:70px; object-fit:cover; border-radius:6px; border:1px solid #f8bbd0;">
                                <?php endif; ?>
                                <div style="flex:1;">
                                    <div style="font-weight:600; color:#ad1457; font-size:1.05em;"><?php echo htmlspecialchars($novel['title']); ?></div>
                                    <div style="color:#6d214f; font-size:0.9em; margin-top:2px;">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                                    <div style="color:#388e3c; font-size:0.9em; margin-top:2px;">Status: <?php echo htmlspecialchars($novel['status']); ?></div>
                                </div>
                                <div class="wishlist-badge">
                                    <?php echo $novel['wishlist_count']; ?> wishlists
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Section - Pie Chart -->
            <div class="right-section">
                <h3 style="color:#ad1457; text-align:center; margin-bottom:20px;">Read Statistics</h3>
                <?php if (!empty($read_stats)): ?>
                <div class="pie-chart-container">
                    <div class="pie-chart" id="pieChart"></div>
                    <div class="tooltip" id="tooltip"></div>
                </div>
                <div class="chart-legend">
                    <?php foreach ($read_stats as $index => $stat): ?>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: <?php echo getColor($index); ?>;"></div>
                            <span><?php echo htmlspecialchars($stat['title']); ?> (<?php echo $stat['reads']; ?> reads)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p style="color:#ad1457; text-align:center;">No read data available yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Bottom Section - All Novels -->
        <div style="margin-top: 32px;">
            <h3 style="color:#ad1457;">All My Novels</h3>
            <?php if (empty($novels)): ?>
                <p style="color:#ad1457; text-align:center; font-size:1.1em; font-weight:500;">You have not added any novels yet.</p>
            <?php else: ?>
                <ul style="list-style:none; padding:0; margin:0;">
                    <?php foreach ($novels as $novel): ?>
                        <li style="background:#fff0f6; border:1.5px solid #f8bbd0; border-radius:12px; margin-bottom:16px; padding:18px 20px; display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:18px;">
                                <?php if (!empty($novel['cover_image'])): ?>
                                    <img src="getImage.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" alt="Cover" style="width:60px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #f8bbd0;">
                                <?php endif; ?>
                                <div>
                                    <span style="font-weight:600; color:#ad1457; font-size:1.08em;"> <?php echo htmlspecialchars($novel['title']); ?> </span>
                                    <div style="color:#6d214f; margin-left:0; margin-top:4px;">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                                    <div style="color:#388e3c; margin-left:0; margin-top:4px;">Status: <?php echo htmlspecialchars($novel['status']); ?></div>
                                </div>
                            </div>
                            <div style="display:flex; gap:10px;">
                                <a href="editNovel.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" class="btn" style="padding:6px 18px; font-size:0.98em;">Edit</a>
                                <a href="deleteNovel.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" class="btn" style="padding:6px 18px; font-size:0.98em; background:#d32f2f; color:#fff;">Delete</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
function getColor($index) {
    $colors = ['#f8bbd0', '#ad1457', '#880e4f', '#ffcdd2', '#e91e63', '#c2185b', '#fce4ec', '#f48fb1'];
    return $colors[$index % count($colors)];
}
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const readStats = <?php echo json_encode($read_stats); ?>;
    const pieChart = document.getElementById('pieChart');
    const tooltip = document.getElementById('tooltip');
    
    if (readStats.length > 0) {
        const totalReads = readStats.reduce((sum, stat) => sum + stat.reads, 0);
        let currentAngle = 0;
        
        readStats.forEach((stat, index) => {
            const percentage = (stat.reads / totalReads) * 100;
            const angle = (percentage / 100) * 360;
            
            // Create pie segment using CSS clip-path
            const segment = document.createElement('div');
            segment.className = 'pie-segment';
            segment.style.backgroundColor = getColor(index);
            
            // Calculate clip-path for pie segment
            const startAngle = currentAngle;
            const endAngle = currentAngle + angle;
            
            // Convert angles to clip-path coordinates
            const startX = 50 + 50 * Math.cos((startAngle - 90) * Math.PI / 180);
            const startY = 50 + 50 * Math.sin((startAngle - 90) * Math.PI / 180);
            const endX = 50 + 50 * Math.cos((endAngle - 90) * Math.PI / 180);
            const endY = 50 + 50 * Math.sin((endAngle - 90) * Math.PI / 180);
            
            // Determine if segment is larger than 180 degrees
            const largeArcFlag = angle > 180 ? 1 : 0;
            
            // Create SVG path for the segment
            const path = `M 50 50 L ${startX} ${startY} A 50 50 0 ${largeArcFlag} 1 ${endX} ${endY} Z`;
            
            // Use SVG for accurate pie segments
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('width', '100%');
            svg.setAttribute('height', '100%');
            svg.setAttribute('viewBox', '0 0 100 100');
            svg.style.position = 'absolute';
            svg.style.top = '0';
            svg.style.left = '0';
            
            const pathElement = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            pathElement.setAttribute('d', path);
            pathElement.setAttribute('fill', getColor(index));
            pathElement.style.cursor = 'pointer';
            pathElement.style.transition = 'all 0.3s ease';
            
            // Add hover events
            pathElement.addEventListener('mouseenter', function(e) {
                tooltip.style.display = 'block';
                tooltip.textContent = `${stat.title}: ${stat.reads} reads (${percentage.toFixed(1)}%)`;
                tooltip.style.left = e.pageX + 10 + 'px';
                tooltip.style.top = e.pageY - 10 + 'px';
                pathElement.style.opacity = '0.8';
                pathElement.style.transform = 'scale(1.02)';
            });
            
            pathElement.addEventListener('mousemove', function(e) {
                tooltip.style.left = e.pageX + 10 + 'px';
                tooltip.style.top = e.pageY - 10 + 'px';
            });
            
            pathElement.addEventListener('mouseleave', function() {
                tooltip.style.display = 'none';
                pathElement.style.opacity = '1';
                pathElement.style.transform = 'scale(1)';
            });
            
            svg.appendChild(pathElement);
            pieChart.appendChild(svg);
            currentAngle += angle;
        });
    }
});

function getColor(index) {
    const colors = ['#f8bbd0', '#ad1457', '#880e4f', '#ffcdd2', '#e91e63', '#c2185b', '#fce4ec', '#f48fb1'];
    return colors[index % colors.length];
}
</script> 