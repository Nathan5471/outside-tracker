<?php
require_once __DIR__ . '/../models/activity.php';
require_once __DIR__ . '/../models/user.php';

function getUsernameById(int $userId)
{
    $user = User::getUserById($userId);
    return $user ? $user['username'] : 'Unknown User';
}

$dailyLeaderboard = Activity::getDailyLeaderboard();
$dailyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $dailyLeaderboard);
$weeklyLeaderboard = Activity::getWeeklyLeaderboard();
$weeklyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $weeklyLeaderboard);
$monthlyLeaderboard = Activity::getMonthlyLeaderboard();
$monthlyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $monthlyLeaderboard);
$allTimeLeaderboard = Activity::getAllTimeLeaderboard();
$allTimeLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $allTimeLeaderboard);

$friendsDailyLeaderboard = Activity::getFriendDailyLeaderboard($_SESSION['user_id']);
$friendsDailyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $friendsDailyLeaderboard);
$friendsWeeklyLeaderboard = Activity::getFriendWeeklyLeaderboard($_SESSION['user_id']);
$friendsWeeklyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $friendsWeeklyLeaderboard);
$friendsMonthlyLeaderboard = Activity::getFriendMonthlyLeaderboard($_SESSION['user_id']);
$friendsMonthlyLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $friendsMonthlyLeaderboard);
$friendsAllTimeLeaderboard = Activity::getFriendAllTimeLeaderboard($_SESSION['user_id']);
$friendsAllTimeLeaderboard = array_map(function ($entry) {
    $entry['username'] = getUsernameById($entry['userId']);
    return $entry;
}, $friendsAllTimeLeaderboard);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outside Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/leaderboard.css">
    <link rel="stylesheet" href="css/navbar.css">
    <script src="/js/navbar.js" defer></script>
</head>

<body>
    <nav>
        <a href="/" class="title">Outside Tracker</a>
        <div class="userSearch">
            <input type="text" id="userSearchInput" placeholder="Search users...">
            <button id="userSearchButton" class="searchButton">Search</button>
        </div>
        <div class="navRight">
            <a href="/about">About</a>
            <a href="/swamp">Swamp</a>
            <a href="/leaderboard">Leaderboard</a>
            <a href="/create">Add Activity</a>
            <button id="logoutButton">Logout</button>
        </div>
    </nav>
    <div class="container">
        <h1>Leaderboard</h1>
        <div class="leaderboardContainer">
            <div class="leaderboardOptions">
                <h2>Leaderboard Options</h2>
                <button id="everyoneButton" class="active" data-type="everyone">Everyone</button>
                <button id="friendsButton" data-type="friends">Friends</button>
                <h2>Time Range</h2>
                <button id="dailyButton" class="active" data-range="daily">Daily</button>
                <button id="weeklyButton" data-range="weekly">Weekly</button>
                <button id="monthlyButton" data-range="monthly">Monthly</button>
                <button id="allTimeButton" data-range="allTime">All Time</button>
            </div>
            <div class="leaderboard">
                <h2 id="leaderboardTitle">Daily Leaderboard</h2>
                <div class="leaderboardData" id="leaderboardData"></div>
            </div>
        </div>
    </div>
</body>

<script>
    let leaderboardOption = 'everyone';
    let timeRange = 'daily';

    const leaderboardTitles = {
        "everyone": {
            "daily": "Daily Leaderboard",
            "weekly": "Weekly Leaderboard",
            "monthly": "Monthly Leaderboard",
            "allTime": "All Time Leaderboard"
        },
        "friends": {
            "daily": "Friends Daily Leaderboard",
            "weekly": "Friends Weekly Leaderboard",
            "monthly": "Friends Monthly Leaderboard",
            "allTime": "Friends All Time Leaderboard"
        }
    }

    function updateLeaderboard() {
        document.getElementById('leaderboardTitle').innerText = leaderboardTitles[leaderboardOption][timeRange];
        let leaderboardData = [];
        if (leaderboardOption === 'everyone') {
            if (timeRange === 'daily') {
                leaderboardData = <?php echo json_encode($dailyLeaderboard); ?>;
            } else if (timeRange === 'weekly') {
                leaderboardData = <?php echo json_encode($weeklyLeaderboard); ?>;
            } else if (timeRange === 'monthly') {
                leaderboardData = <?php echo json_encode($monthlyLeaderboard); ?>;
            } else if (timeRange === 'allTime') {
                leaderboardData = <?php echo json_encode($allTimeLeaderboard); ?>;
            }
        } else if (leaderboardOption === 'friends') {
            if (timeRange === 'daily') {
                leaderboardData = <?php echo json_encode($friendsDailyLeaderboard); ?>;
            } else if (timeRange === 'weekly') {
                leaderboardData = <?php echo json_encode($friendsWeeklyLeaderboard); ?>;
            } else if (timeRange === 'monthly') {
                leaderboardData = <?php echo json_encode($friendsMonthlyLeaderboard); ?>;
            } else if (timeRange === 'allTime') {
                leaderboardData = <?php echo json_encode($friendsAllTimeLeaderboard); ?>;
            }
        }

        const leaderboardDataDiv = document.getElementById('leaderboardData');
        leaderboardDataDiv.innerHTML = '';
        leaderboardData.forEach((entry, index) => {
            const entryDiv = document.createElement('div');
            entryDiv.classList.add('leaderboardEntry');
            entryDiv.innerHTML = `<p>${index + 1}) <a href='/profile/${entry.username}'>${entry.username}</a></p><p>${entry.totalLength} hours</p>`;
            leaderboardDataDiv.appendChild(entryDiv);
        })
    }
    updateLeaderboard();

    document.getElementById('everyoneButton').addEventListener('click', function() {
        if (leaderboardOption === 'everyone') return;
        leaderboardOption = 'everyone';
        document.getElementById('everyoneButton').classList.add('active');
        document.getElementById('friendsButton').classList.remove('active');
        updateLeaderboard();
    })
    document.getElementById('friendsButton').addEventListener('click', function() {
        if (leaderboardOption === 'friends') return;
        leaderboardOption = 'friends';
        document.getElementById('friendsButton').classList.add('active');
        document.getElementById('everyoneButton').classList.remove('active');
        updateLeaderboard();
    })

    document.getElementById('dailyButton').addEventListener('click', function() {
        if (timeRange === 'daily') return;
        timeRange = 'daily';
        document.getElementById('dailyButton').classList.add('active');
        document.getElementById('weeklyButton').classList.remove('active');
        document.getElementById('monthlyButton').classList.remove('active');
        document.getElementById('allTimeButton').classList.remove('active');
        updateLeaderboard();
    })
    document.getElementById('weeklyButton').addEventListener('click', function() {
        if (timeRange === 'weekly') return;
        timeRange = 'weekly';
        document.getElementById('weeklyButton').classList.add('active');
        document.getElementById('dailyButton').classList.remove('active');
        document.getElementById('monthlyButton').classList.remove('active');
        document.getElementById('allTimeButton').classList.remove('active');
        updateLeaderboard();
    })
    document.getElementById('monthlyButton').addEventListener('click', function() {
        if (timeRange === 'monthly') return;
        timeRange = 'monthly';
        document.getElementById('monthlyButton').classList.add('active');
        document.getElementById('dailyButton').classList.remove('active');
        document.getElementById('weeklyButton').classList.remove('active');
        document.getElementById('allTimeButton').classList.remove('active');
        updateLeaderboard();
    })
    document.getElementById('allTimeButton').addEventListener('click', function() {
        if (timeRange === 'allTime') return;
        timeRange = 'allTime';
        document.getElementById('allTimeButton').classList.add('active');
        document.getElementById('dailyButton').classList.remove('active');
        document.getElementById('weeklyButton').classList.remove('active');
        document.getElementById('monthlyButton').classList.remove('active');
        updateLeaderboard();
    })
</script>

</html>