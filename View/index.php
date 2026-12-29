<?php
require_once __DIR__ . "/../Controller/index.php";
$pageTitle = "About";
$cssFile = "style-abid.css";
$scripts = ["index.js"];
require __DIR__ . "/header.php";
?>
<body>

<!-- Sticky top bar -->
<header class="topbar" id="top">
    <div class="logo">
    <img src="../assets/images/CampusRadar_Icon_Transparent.png" alt="CampusRadar logo">
    <div>
        <span class="logo-name">CampusRadar</span>
        <span class="logo-bd">BD</span>
    </div>
</div>
    <nav id="topNav">
        <a class="active" href="#top">About</a>
        <a href="#features">Features</a>
        <a href="#how">How it works</a>
        <a href="#interests">Across Bangladesh</a>
    </nav>
    <div class="login-area">
        <?php if ($visitor) { ?>
            <a class="btn" href="<?= e(dashboardFor($visitor["role"])) ?>">Open my workspace</a>
        <?php } else { ?>
            <a class="btn" href="login.php">Log in</a>
        <?php } ?>
    </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="section-inner">
        <div class="hero-text">
            <span class="hero-tag">BANGLADESH'S STUDENT OPPORTUNITY RADAR</span>
            <h1>Every campus holds an opportunity.</h1>
            <p>CampusRadar brings festivals, hackathons, conferences, workshops and competitions from universities and student communities across Bangladesh into one place.</p>
            <div class="dots">
                <span>&#9679; Discover</span>
                <span>&#9679; Connect</span>
                <span>&#9679; Grow</span>
            </div>
            <p class="small">Made for student communities, campus organizers and curious minds.</p>
        </div>

        <div class="hero-card">
            <div class="hero-card-top">
                <span class="eyebrow">DISCOVER &middot; CONNECT &middot; GROW</span>
                <div class="target"></div>
                <h2>Ideas take flight.</h2>
                <span class="badge yellow">MADE FOR CAMPUS LIFE</span>
            </div>
            <div class="hero-card-bottom">
                <h3>One place for your next step</h3>
                <p class="small">Find opportunities, save events and keep important dates within reach.</p>
            </div>
        </div>
    </div>
</section>

<!-- Strip of four small features -->
<section class="strip">
    <div><span class="icon-box mint">&#10022;</span> Discover opportunities</div>
    <div><span class="icon-box blue">&#10003;</span> Organizer information</div>
    <div><span class="icon-box yellow">&#9719;</span> Deadline awareness</div>
    <div><span class="icon-box pink">&#10023;</span> Across Bangladesh</div>
</section>

<!-- What is CampusRadar -->
<section class="section bg-mint" id="features">
    <div class="section-inner">
        <span class="eyebrow">What is CampusRadar?</span>
        <h2>A home for campus opportunities.</h2>
        <p class="intro">Discover what is happening, keep your plans together, and find your next challenge.</p>
        <div class="row">
            <article class="card col">
                <span class="icon-box blue">01</span> <b>Discover more</b>
                <p class="small mt">Find hackathons, cultural fests, workshops, conferences and more.</p>
            </article>
            <article class="card col">
                <span class="icon-box purple">02</span> <b>Stay organized</b>
                <p class="small mt">Keep saved events and dates together in a simple workspace.</p>
            </article>
            <article class="card col">
                <span class="icon-box yellow">03</span> <b>Know the source</b>
                <p class="small mt">Understand dates, eligibility and registration details at a glance.</p>
            </article>
        </div>
    </div>
</section>

<!-- Students and organizers -->
<section class="section bg-white">
    <div class="section-inner">
        <span class="eyebrow">Built for campus life</span>
        <h2>Useful for students. Helpful for organizers.</h2>
        <div class="row mt">
            <article class="card col for-students">
                <span class="badge green">FOR STUDENTS</span>
                <h3 class="mt">Find a reason to show up.</h3>
                <p class="small">Explore opportunities that fit your interests, goals and campus life.</p>
                <ul>
                    <li>&#10004; Browse by category and location</li>
                    <li>&#10004; Save events and revisit them</li>
                </ul>
            </article>
            <article class="card col for-organizers">
                <span class="badge yellow">FOR ORGANIZERS</span>
                <h3 class="mt">Bring your event to the right crowd.</h3>
                <p class="small">Share clear event details and make next steps easy for students across more campuses.</p>
                <ul>
                    <li>&#10004; Dates and eligibility</li>
                    <li>&#10004; Registration overview</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="section bg-mint" id="how">
    <div class="section-inner">
        <span class="eyebrow">How it works</span>
        <h2>A simple path from discovery to participation.</h2>
        <div class="row mt">
            <article class="card col">
                <span class="circle-num">01</span> <b>Find something interesting</b>
                <p class="small mt">Explore opportunities that match your interests and ambitions.</p>
            </article>
            <article class="card col">
                <span class="circle-num">02</span> <b>Save or register</b>
                <p class="small mt">Save events or use the listed registration instructions.</p>
            </article>
            <article class="card col">
                <span class="circle-num">03</span> <b>Stay ready</b>
                <p class="small mt">Keep important dates and next steps easy to find.</p>
            </article>
        </div>
    </div>
</section>

<!-- Interests -->
<section class="section bg-white" id="interests">
    <div class="section-inner">
        <span class="eyebrow">Explore your interests</span>
        <h2>There is more than one way to grow.</h2>
        <p class="intro">From building something new to meeting your campus community, start where your curiosity leads.</p>
        <div class="row">
            <a class="interest col" href="login.php"><span><span class="icon-box blue">&#8984;</span> Technology &amp; coding</span> &#8599;</a>
            <a class="interest col" href="login.php"><span><span class="icon-box purple">&#9678;</span> Science &amp; research</span> &#8599;</a>
            <a class="interest col" href="login.php"><span><span class="icon-box pink">&#10022;</span> Cultural &amp; arts</span> &#8599;</a>
        </div>
        <div class="row mt">
            <a class="interest col" href="login.php"><span><span class="icon-box yellow">&#9636;</span> Business &amp; case</span> &#8599;</a>
            <a class="interest col" href="login.php"><span><span class="icon-box mint">&#9673;</span> Career &amp; workshops</span> &#8599;</a>
            <a class="interest col" href="login.php"><span><span class="icon-box mint">&#9825;</span> Volunteering</span> &#8599;</a>
        </div>

        <div class="cta">
            <div>
                <h2>One campus can open countless doors.</h2>
                <p>CampusRadar keeps your next opportunity in view.</p>
            </div>
            <?php if ($visitor) { ?>
                <a class="btn btn-yellow" href="<?= e(dashboardFor($visitor["role"])) ?>">Open my workspace</a>
            <?php } else { ?>
                <a class="btn btn-yellow" href="login.php">Log in</a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="section-inner">
        <div class="top">
            <div><div class="logo logo-white">
    <img src="../assets/images/CampusRadar_Icon_Transparent.png" alt="CampusRadar logo">
    <div>
        <span class="logo-name">CampusRadar</span>
        <span class="logo-bd">BD</span>
    </div>
</div></div>
            <nav>
                <a href="#top">About</a>
                <a href="#features">Features</a>
                <a href="#how">How it works</a>
                <a href="#interests">Across Bangladesh</a>
            </nav>
        </div>
        <p class="mt">Every campus. Every opportunity.</p>
        <hr>
        <p class="small">&copy; 2026 CampusRadar BD &middot; Built for student opportunities across Bangladesh</p>
    </div>
</footer>

</body>
</html>
