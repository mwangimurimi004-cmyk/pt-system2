<?php
/**
 * Teacher Calendar View
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();

// Get announcements as calendar events
$stmt = $pdo->prepare("SELECT title, created_at FROM announcements WHERE teacher_id = ? ORDER BY created_at DESC LIMIT 30");
$stmt->execute([$user['id']]);
$events = $stmt->fetchAll();

// Build calendar
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$startDay = date('w', $firstDay);
$monthName = date('F Y', $firstDay);

// Map events to days
$eventsByDay = [];
foreach ($events as $e) {
    $d = date('Y-n-j', strtotime($e['created_at']));
    if (!isset($eventsByDay[$d])) $eventsByDay[$d] = [];
    $eventsByDay[$d][] = $e['title'];
}

$pageTitle = 'Calendar';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Calendar</h1>
        <p>View your announcements and schedule</p>
    </div>

    <div class="calendar-container">
        <div class="calendar-header">
            <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn btn-secondary btn-sm">← Prev</a>
            <h2><?php echo $monthName; ?></h2>
            <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn btn-secondary btn-sm">Next →</a>
        </div>
        <div class="calendar-grid">
            <div class="calendar-day header">Sun</div>
            <div class="calendar-day header">Mon</div>
            <div class="calendar-day header">Tue</div>
            <div class="calendar-day header">Wed</div>
            <div class="calendar-day header">Thu</div>
            <div class="calendar-day header">Fri</div>
            <div class="calendar-day header">Sat</div>
            <?php
            $blankDays = $startDay;
            for ($i = 0; $i < $blankDays; $i++) echo '<div class="calendar-day"></div>';
            $today = date('Y-n-j');
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateKey = "$year-$month-$d";
                $isToday = ($dateKey === $today);
                $hasEvent = isset($eventsByDay[$dateKey]);
                $classes = 'calendar-day';
                if ($isToday) $classes .= ' today';
                if ($hasEvent) $classes .= ' has-event';
                echo "<div class='$classes' title='" . ($hasEvent ? implode(', ', $eventsByDay[$dateKey]) : '') . "'>$d</div>";
            }
            ?>
        </div>
        <p class="mt-2" style="font-size: 0.9rem; color: var(--text-muted);">Days with events are highlighted. Hover to see details.</p>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
