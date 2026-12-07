<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outside Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/about.css">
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
        <div class="about">
            <h1>About Outside Tracker</h1>
            <p>
                Outside Tracker is the first website I've made in PHP! It allows you to track the time you've spent outside each day, sorted into different activities.
                You are able to edit and delete your activities. On the home page, you can see your daily activity and a 91 day activity heatmap showing your daily history.
                I made this for my week 1 project for Hack Club's Terra program. The theme was "Outside," so I picked a color theme that is meant to have different outdoorsy things
                like wood, grass, sun, and sand.
            </p>
            <div class="linkContainer">
                <a href="https://github.com/Nathan5471" target="_blank" rel="noopener noreferrer">My GitHub</a>
                <a href="https://terra.hackclub.com/" target="_blank" rel="noopener noreferrer">Hack Club Terra</a>
                <a href="https://hackclub.com/" target="_blank" rel="noopener noreferrer">Hack Club</a>
            </div>
        </div>
    </div>
</body>

</html>