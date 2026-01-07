    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music - HealthAlpha</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <button class="back-btn" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h1 class="header-title">Music</h1>
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Category Header -->
    <div class="songs-header">
        <div class="container">
            <div class="category-badge">
                <i class="fas fa-spa" id="categoryIcon"></i>
                <span id="categoryName">Meditation</span>
            </div>
            <h1 id="categoryTitle">Meditation Music</h1>
            <p id="categoryDesc">Peaceful tracks for deep meditation and relaxation</p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="songs-list" id="songsList">
                <!-- Songs will be loaded here by JavaScript -->
            </div>
        </div>
    </main>

    <script>
        // Get category from URL
        const urlParams = new URLSearchParams(window.location.search);
        const category = urlParams.get('category') || 'meditation';

        // Category data
        const categories = {
            meditation: {
                name: 'Meditation',
                icon: 'fa-spa',
                title: 'Meditation Music',
                desc: 'Peaceful tracks for deep meditation and relaxation',
                songs: [
                    { title: 'Peaceful Morning', duration: '5:30', icon: 'fa-spa' },
                    { title: 'Inner Silence', duration: '7:15', icon: 'fa-om' },
                    { title: 'Mindful Moments', duration: '6:20', icon: 'fa-spa' },
                    { title: 'Calm Waters', duration: '8:45', icon: 'fa-water' },
                    { title: 'Sacred Space', duration: '10:00', icon: 'fa-spa' },
                    { title: 'Deep Tranquility', duration: '12:30', icon: 'fa-om' },
                    { title: 'Zen Garden', duration: '9:15', icon: 'fa-spa' },
                    { title: 'Peaceful Heart', duration: '7:40', icon: 'fa-heart' }
                ]
            },
            yoga: {
                name: 'Yoga',
                icon: 'fa-heart',
                title: 'Yoga Music',
                desc: 'Soothing sounds for your yoga practice',
                songs: [
                    { title: 'Sun Salutation', duration: '8:00', icon: 'fa-sun' },
                    { title: 'Morning Flow', duration: '10:30', icon: 'fa-heart' },
                    { title: 'Gentle Stretch', duration: '7:20', icon: 'fa-heart' },
                    { title: 'Balance & Peace', duration: '9:45', icon: 'fa-yin-yang' },
                    { title: 'Warrior Pose', duration: '6:15', icon: 'fa-heart' },
                    { title: 'Savasana Bliss', duration: '12:00', icon: 'fa-spa' }
                ]
            },
            sleep: {
                name: 'Sleep',
                icon: 'fa-moon',
                title: 'Sleep Music',
                desc: 'Drift into peaceful slumber with calming melodies',
                songs: [
                    { title: 'Deep Sleep', duration: '30:00', icon: 'fa-moon' },
                    { title: 'Night Whispers', duration: '25:15', icon: 'fa-moon' },
                    { title: 'Starry Night', duration: '28:30', icon: 'fa-star' },
                    { title: 'Dream Weaver', duration: '32:00', icon: 'fa-cloud' },
                    { title: 'Midnight Calm', duration: '27:45', icon: 'fa-moon' },
                    { title: 'Peaceful Slumber', duration: '35:20', icon: 'fa-bed' }
                ]
            },
            focus: {
                name: 'Focus',
                icon: 'fa-brain',
                title: 'Focus Music',
                desc: 'Enhance concentration and productivity',
                songs: [
                    { title: 'Deep Work', duration: '15:00', icon: 'fa-brain' },
                    { title: 'Concentration Flow', duration: '12:30', icon: 'fa-lightbulb' },
                    { title: 'Study Session', duration: '20:00', icon: 'fa-book' },
                    { title: 'Mental Clarity', duration: '18:15', icon: 'fa-brain' },
                    { title: 'Productive Mind', duration: '16:40', icon: 'fa-brain' }
                ]
            },
            nature: {
                name: 'Nature',
                icon: 'fa-leaf',
                title: 'Nature Sounds',
                desc: 'Pure nature recordings for relaxation',
                songs: [
                    { title: 'Ocean Waves', duration: '20:00', icon: 'fa-water' },
                    { title: 'Forest Rain', duration: '18:30', icon: 'fa-cloud-rain' },
                    { title: 'Mountain Stream', duration: '22:15', icon: 'fa-water' },
                    { title: 'Birds Singing', duration: '15:00', icon: 'fa-dove' },
                    { title: 'Thunder Storm', duration: '25:00', icon: 'fa-bolt' },
                    { title: 'Bamboo Forest', duration: '19:45', icon: 'fa-leaf' }
                ]
            },
            energy: {
                name: 'Energy',
                icon: 'fa-bolt',
                title: 'Energy Boost',
                desc: 'Uplifting music to energize your day',
                songs: [
                    { title: 'Morning Energy', duration: '5:00', icon: 'fa-sun' },
                    { title: 'Power Up', duration: '6:30', icon: 'fa-bolt' },
                    { title: 'Motivation', duration: '7:15', icon: 'fa-fire' },
                    { title: 'Active Mind', duration: '8:00', icon: 'fa-bolt' },
                    { title: 'Dynamic Flow', duration: '6:45', icon: 'fa-fire' }
                ]
            }
        };

        // Load category info
        const catData = categories[category] || categories.meditation;
        document.getElementById('categoryIcon').className = `fas ${catData.icon}`;
        document.getElementById('categoryName').textContent = catData.name;
        document.getElementById('categoryTitle').textContent = catData.title;
        document.getElementById('categoryDesc').textContent = catData.desc;

        // Load songs
        const songsList = document.getElementById('songsList');
        catData.songs.forEach((song, index) => {
            const songItem = document.createElement('a');
            songItem.href = `player.html?song=${encodeURIComponent(song.title)}&category=${category}`;
            songItem.className = 'song-item';
            songItem.innerHTML = `
                <div class="song-number">${index + 1}</div>
                <div class="song-cover">
                    <i class="fas ${song.icon}"></i>
                </div>
                <div class="song-info">
                    <h4 class="song-title">${song.title}</h4>
                    <p class="song-duration">${song.duration}</p>
                </div>
                <button class="song-menu" onclick="event.preventDefault(); alert('Options menu');">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            `;
            songsList.appendChild(songItem);
        });
    </script>
    <script src="../js/app.js"></script>
</body>
</html>