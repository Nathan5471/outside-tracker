<?php
require_once __DIR__ . '/../models/user.php';

$searchTerm = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$searchTerm = preg_replace('/\/search\/(.*)/', '$1', $searchTerm);
if (!empty($searchTerm)) {
    $searchResults = User::searchUsers($searchTerm);
} else {
    $searchResults = [];
}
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
    <link rel="stylesheet" href="/css/search.css">
    <link rel="stylesheet" href="/css/navbar.css">
    <script src="/js/navbar.js" defer></script>
</head>

<body>
    <nav>
        <a href="/" class="title">Outside Tracker</a>
        <div class="userSearch">
            <input type="text" id="userSearchInput" placeholder="Search users..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button id="userSearchButton" class="searchButton">Search</button>
        </div>
        <div class=" navRight">
            <a href="/about">About</a>
            <a href="/swamp">Swamp</a>
            <a href="/leaderboard">Leaderboard</a>
            <a href="/create">Add Activity</a>
            <button id="logoutButton">Logout</button>
        </div>
    </nav>
    <div class="container">
        <h1>Search Results for "<?php echo htmlspecialchars($searchTerm); ?>"</h1>
        <?php if (empty($searchResults)) echo '<p class="noResults">No users found.</p>'; ?>
        <?php if (!empty($searchResults)) {
            echo '<div class="resultsContainer">';
            foreach ($searchResults as $user) {
                echo '<a href="/profile/' . htmlspecialchars($user['username']) . '" class="result">';
                echo htmlspecialchars($user['username']);
                echo '</a>';
            }
            echo '</div>';
        }
        ?>
    </div>
</body>

</html>