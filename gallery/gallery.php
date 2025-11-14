<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni - Gallery</title>
    <link rel="stylesheet" href="../css/fonts.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/gallery.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <style>

    </style>
</head>

<body>
    <header id="header">
        <div class="container">
            <div class="headerWrapper">
                <div class="headLeft">
                    <a href="../index.html">
                        <h1>বাঁশগ্রাম হাইস্কুল অ্যালামনাই</h1>
                    </a>
                </div>
                <div class="headRight">
                    <ul>
                        <li><a href="../index.html">হোম</a></li>
                        <li><a href="../site/registration.html">রেজিস্ট্রেশন</a></li>
                        <li class="active"> <a href="../gallery/gallery.php">গ্যালারি</a></li>
                        <li><a href="../site/contact.html">যোগাযোগ</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="galleryWrapper">
        <div class="container">
            <!-- <div class="galleryHead">
                <h2>ফিরে দেখা সেই দিনগুলি</h2>
            </div> -->

            <div class="contactDev">
                <span class="devDetailsSpan">Want to add your batch photos? Send photos to developer 👉 </span>
                <span class="devIsmail"><a href="https://api.whatsapp.com/send?phone=8801403067758">Farhan Taskin Ismail</a></span>
            </div>

            <div class="folderDetails">
                <span>Go to your batch folder.</span>
            </div>

            <div class="gallery-list">
                <?php
                // আপনার আগের কোড: ফোল্ডার খুঁজে বের করার অংশ
                $gallery_dir = './';
                $items = scandir($gallery_dir);
                $folders = [];

                foreach ($items as $item) {
                    if ($item === '.' || $item === '..') {
                        continue;
                    }
                    if (is_dir($gallery_dir . $item)) {
                        $folders[] = $item;
                    }
                }

                // 🚨 আপডেট করা অংশ: কাস্টম সর্টিং লজিক
                usort($folders, function ($a, $b) {
                    // $a এবং $b কি শুধু সংখ্যা (যেমন বছর)
                    $is_a_numeric = is_numeric($a);
                    $is_b_numeric = is_numeric($b);

                    if ($is_a_numeric && $is_b_numeric) {
                        // ১. দুটোই সংখ্যা হলে: সংখ্যা অনুযায়ী উল্টোক্রমে সাজাও (2025 > 2024)
                        return $b - $a;
                    } elseif (!$is_a_numeric && !$is_b_numeric) {
                        // ২. দুটোই টেক্সট হলে: বর্ণানুক্রমে সাজাও (A < B)
                        return strcasecmp($a, $b);
                    } elseif ($is_a_numeric && !$is_b_numeric) {
                        // ৩. একটি সংখ্যা এবং একটি টেক্সট হলে: টেক্সটটিকে আগে দেখাও (যেমন, Annual Sports, তারপর 2025)
                        return 1; // $b (Text) আগে আসবে
                    } else { // !$is_a_numeric && $is_b_numeric
                        // ৪. একটি টেক্সট এবং একটি সংখ্যা হলে: টেক্সটটিকে আগে দেখাও
                        return -1; // $a (Text) আগে আসবে
                    }
                });
                // 🚨 কাস্টম সর্টিং লজিক শেষ

                if (empty($folders)) {
                    echo "<div class='folder-row'><p>No gallery folders found.</p></div>";
                } else {
                    foreach ($folders as $folder) {
                        echo '<div class="folder-row">';

                        // ফোল্ডারের নাম এবং ভিউ লিঙ্ক
                        echo '<a href="folder_view.php?folder=' . urlencode($folder) . '">';
                        echo '<span class="folder-icon"> <i class="fa-solid fa-folder gradient-icon" ></i> </span>';

                        // ফোল্ডারের নাম
                        echo '<span class="folder-name">' . htmlspecialchars($folder) . '</span>';

                        echo '</a>';

                        // থ্রি ডট বাটন
                        echo '<span class="options-btn" onclick="toggleMenu(this)">&#x22EE;</span>';

                        // অপশন মেনু (ডাউনলোড লিঙ্ক)
                        echo '<div class="options-menu">';
                        echo '<a href="download.php?folder=' . urlencode($folder) . '">Download Folder (ZIP)</a>';
                        echo '</div>';

                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <footer id="footerSec" class="footerBottom">
        <div class="footerText">© ২০২৫ বাঁশগ্রাম হাইস্কুল অ্যালামনাই। আমাদের স্মৃতি, আমাদের গর্ব।</div>
    </footer>

    <script>
        // জাভাস্ক্রিপ্ট: মেনু টগল করার জন্য
        function toggleMenu(button) {
            // অন্য সব মেনু বন্ধ করবে
            document.querySelectorAll('.options-menu').forEach(menu => {
                if (menu.parentNode.querySelector('.options-btn') !== button) {
                    menu.style.display = 'none';
                }
            });
            // বর্তমান মেনু টগল করবে
            const menu = button.nextElementSibling;
            if (menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }
        }

        // জাভাস্ক্রিপ্ট: মেনুর বাইরে ক্লিক করলে বন্ধ হবে
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.folder-row')) {
                document.querySelectorAll('.options-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });
    </script>
    <script src="../scripts/main.js"></script>
    <script src="../scripts/responsive.js"></script>
    <script src="../scripts/script.js"></script>
    <script src="../scripts/style.js"></script>

</body>

</html>