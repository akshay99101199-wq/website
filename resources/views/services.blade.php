@extends('layouts.app')
@section('title','Our Services')
@section('content')
<link rel="stylesheet" href="{{ asset('public/assets/css/service-page.css') }}">

<!-- Page Header -->
 <div class="page-header">
    <div class="container">
        <h1 class="animate-fade-up">Our <span style="color: var(--secondary-color);">Services</span></h1>
        <h5 class="text-silver mt-3 animate-fade-up delay-1">Software for <span>every stage.</span></h5>
        <p class="text-silver mt-3 animate-fade-up delay-2">Secure software and technology solutions built <br/>around the way your business works.
        </p>

        <ul class="breadcrumb animate-fade-up delay-3">
            <li><a href="{{ route('home') }}"> Home</a></li>
            <li>/</li>
            <li class="active">Services</li>
        </ul>
    </div>
</div>

<main class="services-page">
<!-- 1. Page Services Section -->
<section class="section-padding" style="background-color: #fafbfc;">
    <div class="container">
        <div class="service-catalog-heading animate-on-scroll">
            <span class="sub-heading">BUSINESS SYSTEMS</span>
            <h2>Tools for the work <span>you do.</span></h2>
            <p>Choose a focused solution or bring your operations together with one technology partner.</p>
        </div>
        <div class="service-grid">
            <article class="service-item animate-on-scroll" tabindex="0" aria-label="Nidhi Software features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-laptop-code"></i></div>
                        <span class="service-index">01 <i></i> FINANCE</span>
                        <h3>Nidhi Software</h3>
                        <p>Manage member accounts, daily operations, and loans with secure, automated workflows.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">01 <i></i> KEY FEATURES</span>
                        <h3>Nidhi Software</h3>
                        <ul><li>Member and account management</li><li>Savings and deposit tracking</li><li>Loan and repayment workflows</li><li>Automated reports and transactions</li></ul>
                        <a href="{{ route('nidhi-software') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
            <article class="service-item animate-on-scroll delay-1" tabindex="0" aria-label="NBFC Software features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-university"></i></div>
                        <span class="service-index">02 <i></i> LENDING</span>
                        <h3>NBFC Software</h3>
                        <p>Manage loan operations, EMI collections, and accounting with a secure lending platform.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">02 <i></i> KEY FEATURES</span>
                        <h3>NBFC Software</h3>
                        <ul><li>Loan and customer management</li><li>EMI schedules and collections</li><li>Payment and account tracking</li><li>Operational reports and insights</li></ul>
                        <a href="{{ route('nbfc-software') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
            <article class="service-item animate-on-scroll delay-2" tabindex="0" aria-label="ERP Accounting features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-file-invoice-dollar"></i></div>
                        <span class="service-index">03 <i></i> OPERATIONS</span>
                        <h3>ERP Accounting</h3>
                        <p>Bring finances, inventory, and billing together with a connected business system.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">03 <i></i> KEY FEATURES</span>
                        <h3>ERP Accounting</h3>
                        <ul><li>Accounting and financial records</li><li>Inventory and stock management</li><li>Billing and invoice workflows</li><li>Centralized business reporting</li></ul>
                        <a href="{{ route('erp-accounting') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
            <article class="service-item animate-on-scroll" tabindex="0" aria-label="eCommerce App features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-shopping-cart"></i></div>
                        <span class="service-index">04 <i></i> COMMERCE</span>
                        <h3>eCommerce App</h3>
                        <p>Grow online sales with a tailored storefront for smooth B2B and B2C shopping.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">04 <i></i> KEY FEATURES</span>
                        <h3>eCommerce App</h3>
                        <ul><li>Custom B2B and B2C storefronts</li><li>Product catalog and order management</li><li>Secure checkout integrations</li><li>Responsive shopping experiences</li></ul>
                        <a href="{{ route('ecommerce') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
            <article class="service-item animate-on-scroll delay-1" tabindex="0" aria-label="Mobile Apps features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
                        <span class="service-index">05 <i></i> MOBILE</span>
                        <h3>Mobile Apps</h3>
                        <p>Connect with customers through thoughtfully designed apps for Android and iOS.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">05 <i></i> KEY FEATURES</span>
                        <h3>Mobile Apps</h3>
                        <ul><li>Android and iOS app development</li><li>Intuitive, responsive interfaces</li><li>Secure API and platform integrations</li><li>Push notifications and engagement</li></ul>
                        <a href="{{ route('mobile-apps') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
            <article class="service-item animate-on-scroll delay-2" tabindex="0" aria-label="Cloud Hosting features">
                <div class="service-card-inner">
                    <div class="service-card-face service-card-front">
                        <div class="icon-box"><i class="fas fa-cloud"></i></div>
                        <span class="service-index">06 <i></i> CLOUD</span>
                        <h3>Cloud Hosting</h3>
                        <p>Deploy applications on secure, scalable cloud infrastructure built for your needs.</p>
                        <span class="service-flip-hint">Hover to explore features <i class="fas fa-rotate"></i></span>
                    </div>
                    <div class="service-card-face service-card-back">
                        <span class="service-index">06 <i></i> KEY FEATURES</span>
                        <h3>Cloud Hosting</h3>
                        <ul><li>Secure application deployment</li><li>Scalable cloud infrastructure</li><li>Backups and uptime monitoring</li><li>Managed hosting and support</li></ul>
                        <a href="{{ route('cloud-hosting') }}" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="service-flow-band" aria-labelledby="service-flow-title">
    <div class="container service-flow-inner">
        <div class="service-flow-heading animate-on-scroll">
            <span>HOW WE WORK</span>
            <h2 id="service-flow-title">From business need to <em>better work.</em></h2>
        </div>
        <ol class="service-flow-list">
            <li class="animate-on-scroll"><span>01</span><div><h3>Understand</h3><p>Map your goals and workflow.</p></div></li>
            <li class="animate-on-scroll delay-1"><span>02</span><div><h3>Build</h3><p>Shape the right software setup.</p></div></li>
            <li class="animate-on-scroll delay-2"><span>03</span><div><h3>Support</h3><p>Keep your operations moving.</p></div></li>
        </ol>
    </div>
</section>

<!-- 2. What We Do Section -->
<section class="section-padding">
    <div class="container flex-container">
        <div class="service-overview-copy animate-on-scroll">
            <span class="sub-heading">WHAT WE DO</span>
            <h2 class="service-overview-title">One partner for <span>every moving part.</span></h2>
            <p>We connect the software, infrastructure, and support your business needs to work with more clarity and less manual effort.</p>

            <ul class="what-we-do-list service-capability-list">
                <li><i class="fas fa-check-circle"></i> Financial and lending systems</li>
                <li><i class="fas fa-check-circle"></i> Commerce and mobile experiences</li>
                <li><i class="fas fa-check-circle"></i> ERP, cloud, and custom integrations</li>
            </ul>
            <a href="{{ route('contact') }}" class="btn btn-dark-solid mt-3">Discuss your requirements <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="overlap-images animate-on-scroll delay-1">
            <img src="https://images.unsplash.com/photo-1531498860502-7c67cf02f657?q=80&w=2070&auto=format&fit=crop"
                class="img-1" alt="What we do">
            <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=1469&auto=format&fit=crop"
                class="img-2" alt="Working">

            <div class="experience-box">
                <div class="exp-number">10<span style="font-size:30px">+</span></div>
                <div>
                    <h4 style="color:var(--white); margin:0;">Years of experience</h4>
                    <p style="margin:0; font-size:13px; opacity:0.8;">in IT Software</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding service-faq-section" aria-labelledby="service-faq-heading">
    <div class="container service-faq-layout">
        <div class="service-faq-heading animate-on-scroll">
            <span class="sub-heading">FAQ</span>
            <h2 id="service-faq-heading">Questions, <span>answered.</span></h2>
            <p>A few helpful details before we start planning your solution.</p>
            <a href="{{ route('contact') }}" class="service-faq-contact">Still have a question? Contact us <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="service-faq-list animate-on-scroll delay-1">
            <details class="service-faq-item" open>
                <summary>What kind of software solutions do you offer?</summary>
                <p>We work across Nidhi and NBFC software, ERP accounting, eCommerce, mobile applications, cloud hosting, and custom integrations.</p>
            </details>
            <details class="service-faq-item">
                <summary>Can a solution fit our existing workflow?</summary>
                <p>Yes. We start by understanding your operations and requirements, then shape the implementation around the way your team works.</p>
            </details>
            <details class="service-faq-item">
                <summary>Can you help us choose the right service?</summary>
                <p>Share your goals and current challenges with us. We can discuss the options and recommend a practical starting point.</p>
            </details>
            <details class="service-faq-item">
                <summary>How do we get started?</summary>
                <p>Use the contact form to tell us about your project. Our team will follow up to understand your needs and next steps.</p>
            </details>
        </div>
    </div>
</section>

<section class="ecosystem-flow-section cta-section section-padding" aria-label="Connected digital channels">
        <div class="container">
            <div class="ecosystem-flow-diagram cta-box animate-on-scroll">
                <svg class="ecosystem-flow-connectors" viewBox="0 0 1200 500" preserveAspectRatio="none"
                    aria-hidden="true">
                    <defs>
                        <marker id="ecosystem-flow-arrow" markerWidth="8" markerHeight="8" refX="7" refY="4"
                            orient="auto" markerUnits="userSpaceOnUse">
                            <path d="M0 0L8 4L0 8Z" fill="#f5822a"></path>
                        </marker>
                    </defs>
                    <path class="ecosystem-flow-path" d="M195 130H320C390 130 375 250 520 250"></path>
                    <path class="ecosystem-flow-path" d="M355 68H365C440 68 410 250 520 250"></path>
                    <path class="ecosystem-flow-path" d="M311 188H325C395 188 405 250 520 250"></path>
                    <path class="ecosystem-flow-path" d="M311 313H325C395 313 405 250 520 250"></path>
                    <path class="ecosystem-flow-path" d="M195 373H320C390 373 375 250 520 250"></path>
                    <path class="ecosystem-flow-path" d="M388 443H398C473 443 410 250 520 250"></path>
                    <circle class="ecosystem-flow-junction" cx="520" cy="250" r="5"></circle>
                    <path class="ecosystem-flow-path ecosystem-flow-path-main"
                        d="M526 250H620" marker-end="url(#ecosystem-flow-arrow)"></path>
                    <path class="ecosystem-flow-path ecosystem-flow-path-main"
                        d="M925 250H1040" marker-end="url(#ecosystem-flow-arrow)"></path>
                </svg>

                <div class="ecosystem-flow-sources">
                    <h3>Our Solutions</h3>
                    <ul>
                        <li class="ecosystem-flow-source-paid"><i class="fa-solid fa-users" aria-hidden="true"></i> Nidhi Software</li>
                        <li class="ecosystem-flow-source-inapp"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i> Mobile Apps</li>
                        <li class="ecosystem-flow-source-display"><i class="fa-solid fa-landmark" aria-hidden="true"></i> NBFC Software</li>
                        <li class="ecosystem-flow-source-dsp"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i> ERP &amp; Accounts</li>
                        <li class="ecosystem-flow-source-web"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> E-commerce</li>
                        <li class="ecosystem-flow-source-social"><i class="fa-solid fa-code" aria-hidden="true"></i> Custom Software</li>
                    </ul>
                </div>

                <div class="ecosystem-flow-note ecosystem-flow-note-top">
                    Secure, reliable technology designed around your business needs.
                </div>
                <div class="ecosystem-flow-network" aria-label="Dhronix Bharat Technologies brings software solutions together">
                    <div class="ecosystem-flow-orbit"></div>
                    <div class="ecosystem-flow-core">
                        <img class="ecosystem-flow-core-logo" src="{{ asset('public/assets/favicon.png') }}"
                            alt="Dhronix Bharat Technologies logo">
                        <span>Dhronix Bharat<br>Technologies</span>
                    </div>
                    <div class="ecosystem-flow-feature ecosystem-flow-feature-security">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        <span>Secure Software</span>
                    </div>
                    <div class="ecosystem-flow-feature ecosystem-flow-feature-performance">
                        <i class="fa-solid fa-cloud" aria-hidden="true"></i>
                        <span>Cloud Solutions</span>
                    </div>
                    <div class="ecosystem-flow-feature ecosystem-flow-feature-ai">
                        <i class="fa-solid fa-gears" aria-hidden="true"></i>
                        <span>Business Automation</span>
                    </div>
                </div>
                <div class="ecosystem-flow-note ecosystem-flow-note-bottom">
                    From finance and ERP to e-commerce, one technology partner for your business.
                </div>

                <div class="ecosystem-flow-outcome">
                    <i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i>
                    <strong>Business<br>Growth</strong>
                </div>
            </div>
        </div>
    </section>
 </main>

@endsection
