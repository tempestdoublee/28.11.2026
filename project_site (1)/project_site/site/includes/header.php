        <header class="container">
            <span class="logo">logo</span>
            <nav>
                <ul>
                    <li class="<?= ($currentPage ?? '') === 'home' ? 'active': ''?>"><a href="index.php">Home</a></li>
                    <li class="<?= ($currentPage ?? '') === 'about' ? 'active': ''?>"><a href="about.php">About</a></li>
                    <li><a href="#">Portfolio</a></li>
                    <li class="<?= ($currentPage ?? '') === 'news' ? 'active': ''?>"><a href="news.php">News</a></li>
                    <li class="btn"><a href="contacts.php">Contacts</a></li>
                </ul>
            </nav>
        </header>