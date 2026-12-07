
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ThreatLens - Cyber Security Analysis Platform</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="/" class="brand">
        <span class="brand-icon">✦</span>
        Threat<span>Lens</span>
    </a>

    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
    </div>

    <div class="nav-actions">
        <a href="{{ route('login') }}" class="login">Login</a>

        <a href="{{ route('register') }}" class="btn btn-small">
            Get Started ↗
        </a>
    </div>
</nav>

<main>

    {{-- HERO SECTION --}}
    <section class="hero" id="home">

        <div class="hero-content">

            <div class="eyebrow">
                <span class="pulse"></span>
                DIGITAL SECURITY ANALYSIS PLATFORM
            </div>

            <h1>
                See Threats.<br>
                <span>Stay Secure.</span>
            </h1>

            <p class="hero-description">
                Identify potential digital threats, analyze security risks,
                and protect your digital environment through one integrated
                security analysis platform.
            </p>

            <div class="hero-buttons">
                <a href="#features" class="btn">Explore Platform ↗</a>
                <a href="#about" class="btn btn-outline">Learn More</a>
            </div>

            <div class="hero-stats">
                <div>
                    <h3>01</h3>
                    <p>URL Analysis</p>
                </div>

                <div>
                    <h3>02</h3>
                    <p>IP Intelligence</p>
                </div>

                <div>
                    <h3>03</h3>
                    <p>Domain Analysis</p>
                </div>
            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-glow"></div>

            <div class="scanner-card">

                <div class="scanner-header">
                    <div class="window-dots">
                        <i></i><i></i><i></i>
                    </div>

                    <span>THREATLENS / SECURITY</span>
                    <span class="live">● SYSTEM</span>
                </div>

                <div class="scanner-body">

                    <div class="shield">✦</div>

                    <p class="scanner-label">
                        SECURITY ANALYSIS
                    </p>

                    <h2>Threat Detection</h2>

                    <p class="scanner-subtitle">
                        Your digital security starts here.
                    </p>

                    <div class="scan-line">
                        <span></span>
                    </div>

                    <div class="scanner-info">
                        <span>ANALYSIS ENGINE</span>
                        <span class="green-text">READY FOR SCANNING</span>
                    </div>

                    <div class="scanner-bottom">

                        <div>
                            <small>PLATFORM</small>
                            <strong>ThreatLens</strong>
                        </div>

                        <div>
                            <small>VERSION</small>
                            <strong>1.0.0</strong>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>

    {{-- FEATURES SECTION --}}
    <section class="features" id="features">

        <div class="section-heading">

            <span class="eyebrow">OUR CAPABILITIES</span>

            <h2>
                Security Analysis <span>Made Simple.</span>
            </h2>

            <p>
                Explore different security analysis capabilities in one platform.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card">
                <div class="feature-icon">↗</div>
                <h3>URL Scanner</h3>
                <p>
                    Analyze URLs to identify suspicious links and potential phishing threats.
                </p>
                <span>01 / ANALYSIS</span>
            </article>

            <article class="feature-card">
                <div class="feature-icon">⌘</div>
                <h3>IP Scanner</h3>
                <p>
                    Examine IP address information and identify potential threat indicators.
                </p>
                <span>02 / INTELLIGENCE</span>
            </article>

            <article class="feature-card">
                <div class="feature-icon">◎</div>
                <h3>Domain Analyzer</h3>
                <p>
                    Inspect domain information, DNS records, and security configurations.
                </p>
                <span>03 / DOMAIN</span>
            </article>

            <article class="feature-card">
                <div class="feature-icon">▤</div>
                <h3>File Scanner</h3>
                <p>
                    Analyze file hashes and check suspicious files using security services.
                </p>
                <span>04 / FILE ANALYSIS</span>
            </article>

            <article class="feature-card">
                <div class="feature-icon">⌑</div>
                <h3>Password Checker</h3>
                <p>
                    Evaluate password strength and provide recommendations for better security.
                </p>
                <span>05 / PROTECTION</span>
            </article>

            <article class="feature-card">
                <div class="feature-icon">▥</div>
                <h3>Security Reports</h3>
                <p>
                    Review scan history and access detailed security analysis reports.
                </p>
                <span>06 / REPORTING</span>
            </article>

        </div>

    </section>

    {{-- ABOUT SECTION --}}
    <section class="about" id="about">

        <div>
            <span class="eyebrow">ABOUT THREATLENS</span>

            <h2>
                Understand Risks.<br>
                <span>Make Better Decisions.</span>
            </h2>
        </div>

        <p>
            ThreatLens is a web-based digital security analysis platform
            designed to help users examine digital assets and understand
            potential cybersecurity threats through integrated analysis tools.
        </p>

    </section>

</main>

{{-- FOOTER --}}
<footer>

    <a href="/" class="brand">
        <span class="brand-icon">✦</span>
        Threat<span>Lens</span>
    </a>

    <p>
        © 2026 ThreatLens. Digital Security Analysis Platform.
    </p>

    <span>SECURE YOUR DIGITAL WORLD.</span>

</footer>

</body>
</html>
