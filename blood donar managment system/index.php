<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Bloodline | Donate Blood, Save Lives';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-dot"></span> A little of you. A lot for someone.</p>
        <h1>Donate blood.<br><span>Save lives.</span></h1>
        <p class="hero-intro">A community-powered network connecting generous donors with people who need a second chance.</p>
        <div class="hero-actions">
            <a class="button button-primary" href="register.php">Become a donor <span aria-hidden="true">↗</span></a>
            <a class="text-link" href="search.php">Find blood near you <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-note"><span class="note-line"></span><span>Every 2 seconds, someone needs blood.</span></div>
    </div>
    <div class="hero-art" aria-label="A blood donation bag ready to help someone" role="img">
        <div class="art-sun"></div>
        <div class="art-label art-label-top">A gift that<br>keeps someone here.</div>
        <div class="blood-bag">
            <div class="bag-cap"></div><div class="bag-loop"></div>
            <div class="bag-face"><span class="bag-cross">+</span><span class="bag-type">TYPE<br><b>O+</b></span></div>
            <div class="bag-liquid"></div><div class="bag-measure"><i></i><i></i><i></i><i></i></div>
            <div class="bag-tube"></div>
        </div>
        <div class="art-label art-label-bottom"><span class="label-star">✳</span><span>Ready when<br>you are.</span></div>
        <span class="art-orbit orbit-one"></span><span class="art-orbit orbit-two"></span>
    </div>
</section>

<section class="impact-strip" aria-label="Blood donation facts">
    <div><span class="impact-number">01</span><p>Donation takes<br><strong>about 10 minutes</strong></p></div>
    <span class="impact-divider"></span>
    <div><span class="impact-number">02</span><p>One donation can help<br><strong>up to 3 people</strong></p></div>
    <span class="impact-divider"></span>
    <div><span class="impact-number">03</span><p>Donated blood has<br><strong>no substitute</strong></p></div>
</section>

<section class="how-section">
    <div class="section-heading"><p class="eyebrow">Small steps. Real impact.</p><h2>How you can help</h2></div>
    <div class="steps-grid">
        <a class="step-item" href="register.php"><span class="step-number">01</span><span class="step-icon" aria-hidden="true">♡</span><h3>Join the community</h3><p>Register as a donor and let nearby people know you’re willing to help.</p><span class="step-arrow" aria-hidden="true">↗</span></a>
        <a class="step-item" href="search.php"><span class="step-number">02</span><span class="step-icon" aria-hidden="true">⌕</span><h3>Find a donor</h3><p>Search by blood group and city to find registered donors in your area.</p><span class="step-arrow" aria-hidden="true">↗</span></a>
        <a class="step-item" href="request.php"><span class="step-number">03</span><span class="step-icon" aria-hidden="true">＋</span><h3>Request blood</h3><p>Share patient and hospital details so your request can reach the community.</p><span class="step-arrow" aria-hidden="true">↗</span></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>