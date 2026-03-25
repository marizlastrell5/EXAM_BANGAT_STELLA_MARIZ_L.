<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

$anime_titles = [
    "My Hero Academia",
    "Naruto",
    "Haikyu",
    "Kimi No Na wa",
    "fireworks",
    "spy x family",
    "Attack on Titan: The Last Attack (2024)",
    "Bleach",
];

$anime_images = [
    "mha1.jpg",
    "naruto.jpg",
    "haikyu.jpg",
    "yourname.jpg",
    "fireworks.jpg",
    "spy.jpg",
    "aot.jpg",
    "bleach.jpg",
];

$anime_eps = [4, 9, 11, 3, 12, 10, 2, 5];

$anime_desc = [
    "is a popular superhero anime/manga about Izuku Midoriya, a boy born without powers (Quirk) in a world where 80% of people have them. After being gifted powers by his idol, All Might, he enrolls in a prestigious high school to become a professional hero, facing villains, intense training, and learning what true heroism entails. ",
    "is a Japanese manga and anime series following a shunned, energetic ninja-in-training from Konohagakure (Hidden Leaf Village) who hosts the Nine-Tailed Fox, a beast that attacked his village, sealed inside him as a baby. He aspires to become the Hokage, the village leader, to gain recognition and protect others.",
    "is a popular Japanese manga series by Haruichi Furudate about high school volleyball, following protagonist Shoyo Hinata's journey to become a great player despite his short stature, alongside his rival Tobio Kageyama. The series ran in Weekly Shōnen Jump from 2012 to 2020, collecting into 45 volumes, and is praised for its character development, realistic portrayal of the sport, and focus on teamwork and perseverance. It has been adapted into a successful anime series and has a spin-off manga, Haikyū!! Bu!!.  ",
    "is a visually stunning 2016 romantic fantasy-drama directed by Makoto Shinkai. It follows a Tokyo city boy and a rural girl who suddenly start swapping bodies, forming a deep bond while searching for the reason behind the phenomenon and trying to overcome a tragic, time-bending fate. ",
    "is a romantic sci-fi anime film by studio Shaft that follows middle schoolers Norimichi and Nazuna, who use a magical, time-altering marble to repeat a summer day and escape their mundane lives.",
    "is an action-comedy anime/manga about a master spy, Twilight (Loid Forger), who must form a fake family to investigate a political target. Unbeknownst to him, his adopted daughter is a telepath (Anya), and his fake wife is a skilled assassin (Yor), creating a chaotic, heartfelt, and secret-filled household.",
    "Eren's Rumbling to destroy the world and the final battle between former friends to stop him. .",
    "Japanese anime/manga series by Tite Kubo about Ichigo Kurosaki gaining Soul Reaper powers to fight Hollows and protect humans. Features epic battles, Soul Society arc, and Thousand-Year Blood War adaptation.",
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HOMEPAGE</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="video-bg-wrapper">
        <video class="video-bg" src="eyes.mp4" autoplay muted loop playsinline></video>
        <div class="video-overlay"></div>

        <!-- Navbar -->
        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img
                    class="navbar-logo"
                    src="rose.jpg."
                    onerror="this.style.background='#e87c1e';this.src='';"
                    alt="Logo" />
                <span class="navbar-title">RAMZI HUB
                </span>
            </a>
            <div class="navbar-actions">
                <span style="color:#aaa;font-size:.9rem;margin-right:8px;">
                    Hi, <?= htmlspecialchars($_SESSION['registered_name']?? 'User') ?>
                </span>

                <a href="logout.php" class="btn-outline btn-logout">Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="homepage-main">
            <h2>&#127981; Latest Episodes</h2>

            <div class="anime-grid">
                <?php for ($i = 0; $i < count($anime_titles); $i++): ?>
                    <div class="anime-card">
                        <img
                            src="<?= htmlspecialchars($anime_images[$i]) ?>"
                            alt="<?= htmlspecialchars($anime_titles[$i]) ?>"
                            onerror="this.src='https://via.placeholder.com/300x220?text=No+Image';" />
                        <div class="anime-card-body">
                            <h3><?= htmlspecialchars($anime_titles[$i]) ?></h3>
                            <p><?= htmlspecialchars($anime_desc[$i]) ?></p>
                        </div>
                        <div class="anime-card-footer">
                            <span class="anime-ep">Ep. <?= $anime_eps[$i] ?></span>
                            <a href="#" class="btn-watch">Watch &#9654;</a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer>
            <div>Copyright &copy; 2026. All rights reserved.</div>
            <div>Designed with <span class="heart">&#9829;</span> | Computer Programming - D</div>
        </footer>
    </div>
</body>

</html>