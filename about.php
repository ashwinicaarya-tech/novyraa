<?php
/**
 * About Page
 * Company information and mission
 */

session_start();
require_once('include/common.php');

$page_title = 'About Us - Novyraa';
require_once('include/header.php');
?>

<!-- About Section -->
<section class="sp">
    <div class="container">
        <div class="text-center mb-5 rv">
            <span class="slbl">About Novyraa</span>
            <h1 class="stitle">We built Novyraa with one belief:&nbsp;<span class="gt">every business deserves to compete with AI — not just the ones with enterprise budgets.</span></h1>
            <p class="ssub mx-auto" style="max-width:600px" style="text-align: justify;">We built it to help businesses rise. Every tool, every service, and every decision at Novyraa is driven by one mission — to make AI work for the real world.</p>
        </div>
        
        <!-- How Novyraa Came to Be -->
        <div class="mb-5">
            <div style="text-align:center;margin-bottom:50px">
                <span class="slbl">How Novyraa Came to Be</span>
            </div>
            
            <div style="max-width:800px;margin:0 auto">
                <!-- Timeline Item 1 -->
                <div style="display:flex;gap:30px;margin-bottom:50px;position:relative">
                    <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center">
                        <div style="width:50px;height:50px;background:#8B5CF6;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:24px;margin-bottom:20px;position:relative;z-index:2">
                            ●
                        </div>
                        <div style="width:2px;height:60px;background:linear-gradient(to bottom, #8B5CF6, #ddd);position:absolute;top:50px;z-index:1"></div>
                    </div>
                    <div style="padding-top:8px">
                        <h3 class="fw-semibold mb-2" style="font-size:1.1rem">We witnessed the problem</h3>
                        <p style="color:var(--tx2);line-height:1.75">
                            Great businesses losing customers not because of poor service — but because they lacked the right tools to respond fast, market smart, and be found online.
                        </p>
                    </div>
                </div>
                
                <!-- Timeline Item 2 -->
                <div style="display:flex;gap:30px;margin-bottom:50px;position:relative">
                    <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center">
                        <div style="width:50px;height:50px;background:#FBBF24;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:24px;margin-bottom:20px;position:relative;z-index:2">
                            💡
                        </div>
                        <div style="width:2px;height:60px;background:linear-gradient(to bottom, #FBBF24, #ddd);position:absolute;top:50px;z-index:1"></div>
                    </div>
                    <div style="padding-top:8px">
                        <h3 class="fw-semibold mb-2" style="font-size:1.1rem">We saw the AI opportunity</h3>
                        <p style="color:var(--tx2);line-height:1.75">
                            AI was transforming enterprise businesses. But the tools were complex, expensive, and inaccessible to the small and medium businesses that needed them most.
                        </p>
                    </div>
                </div>
                
                <!-- Timeline Item 3 -->
                <div style="display:flex;gap:30px;margin-bottom:50px;position:relative">
                    <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center">
                        <div style="width:50px;height:50px;background:#A78BFA;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:24px;margin-bottom:20px;position:relative;z-index:2">
                            ⚙️
                        </div>
                        <div style="width:2px;height:60px;background:linear-gradient(to bottom, #A78BFA, #ddd);position:absolute;top:50px;z-index:1"></div>
                    </div>
                    <div style="padding-top:8px">
                        <h3 class="fw-semibold mb-2" style="font-size:1.1rem">We built the solution</h3>
                        <p style="color:var(--tx2);line-height:1.75">
                            Using our combined experience in AI, development, and business consulting, we built six tools — practical, proven, and designed to deliver results within 30 days.
                        </p>
                    </div>
                </div>
                
                <!-- Timeline Item 4 -->
                <div style="display:flex;gap:30px;position:relative">
                    <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center">
                        <div style="width:50px;height:50px;background:#FBBF24;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:24px;position:relative;z-index:2">
                            ⭐
                        </div>
                    </div>
                    <div style="padding-top:8px">
                        <h3 class="fw-semibold mb-2" style="font-size:1.1rem">Novyraa was born</h3>
                        <p style="color:var(--tx2);line-height:1.75">
                            A rising star — built to help every business it touches rise with it. That name isn't accidental. It's a commitment we make to every client from day one.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Our Mission Section -->
        <div class="row g-4 align-items-center mt-5 pt-5">
            <div class="col-lg-12">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px;text-align:center">
                    <h3 class="fs-4 fw-semibold mb-4">Our Mission</h3>
                    <p style="color:var(--tx2);line-height:1.8;font-size:1.05rem;max-width:700px;margin:0 auto">
                        To enable every business to compete, grow, and lead in the AI era — without needing a technology degree or an enterprise budget.
                    </p>
                    <p style="color:var(--tx2);line-height:1.8;font-size:0.95rem;max-width:700px;margin:20px auto 0;font-style:italic">
                        That's not a tagline. It's the standard we hold ourselves to with every client, every service, and every decision we make.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="sp" style="background:var(--bg2)">
    <div class="container">
        <div class="text-center mb-5 rv">
            <span class="slbl">WHAT WE STAND FOR</span>
            <h2 class="stitle">Our <span class="gt">core values</span></h2>
            <p class="ssub mx-auto" style="max-width:700px">Four principles that guide every decision, every recommendation, and every relationship at Novyraa.</p>
        </div>
        
        <div class="row g-4">
            <!-- Value 1 -->
            <div class="col-md-6 rv">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px;min-height:280px;display:flex;flex-direction:column;justify-content:space-between">
                    <div style="font-size:2rem;margin-bottom:20px">🤝</div>
                    <div>
                        <h3 class="fw-semibold mb-3" style="font-size:1.2rem;color:var(--tx1)">Rise together</h3>
                        <p style="color:var(--tx2);line-height:1.75;font-size:0.95rem">
                            Your success is our success. We measure our own performance by the growth of the businesses we work with. When you rise, we rise.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Value 2 -->
            <div class="col-md-6 rv" style="transition-delay:.1s">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px;min-height:280px;display:flex;flex-direction:column;justify-content:space-between">
                    <div style="font-size:2rem;margin-bottom:20px">✨</div>
                    <div>
                        <h3 class="fw-semibold mb-3" style="font-size:1.2rem;color:var(--tx1)">Simplicity over complexity</h3>
                        <p style="color:var(--tx2);line-height:1.75;font-size:0.95rem">
                            Powerful technology should feel effortless. We translate complex AI into simple, clear tools that any business owner can use and understand.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Value 3 -->
            <div class="col-md-6 rv" style="transition-delay:.2s">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px;min-height:280px;display:flex;flex-direction:column;justify-content:space-between">
                    <div style="font-size:2rem;margin-bottom:20px">🛡️</div>
                    <div>
                        <h3 class="fw-semibold mb-3" style="font-size:1.2rem;color:var(--tx1)">Integrity always</h3>
                        <p style="color:var(--tx2);line-height:1.75;font-size:0.95rem">
                            We tell you what works, what doesn't, and what you actually need — not what earns us the most. Honesty is non-negotiable, always.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Value 4 -->
            <div class="col-md-6 rv" style="transition-delay:.3s">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px;min-height:280px;display:flex;flex-direction:column;justify-content:space-between">
                    <div style="font-size:2rem;margin-bottom:20px">🔄</div>
                    <div>
                        <h3 class="fw-semibold mb-3" style="font-size:1.2rem;color:var(--tx1)">Continuous improvement</h3>
                        <p style="color:var(--tx2);line-height:1.75;font-size:0.95rem">
                            AI evolves fast. So do we. Our tools, strategies, and knowledge are always improving to keep your business ahead of the competition.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="sp" style="background:var(--bg2)">
    <div class="container">
        <div class="text-center mb-5 rv">
            <span class="slbl">THE PEOPLE BEHIND NOVYRAA</span>
            <h2 class="stitle mb-3">The team behind <span class="gt">Novyraa</span></h2>
            <p class="ssub mx-auto mb-4" style="max-width:500px;font-size:1.1rem">Real experts. Real experience. Real results.</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div style="background:var(--sf);border:1px solid var(--bd);border-radius:18px;padding:40px">
                    <p style="color:var(--tx2);line-height:1.85;font-size:1rem;margin-bottom:20px">
                        Novyraa was built by a team of <span class="fw-semibold">developers, quality engineers, and AI specialists</span> with over <span class="fw-semibold">10 years of combined experience</span> across corporate enterprise environments, product development, and business consulting. We've built products from scratch, shipped them to real users, and consulted for businesses across multiple industries.
                    </p>
                    <p style="color:var(--tx2);line-height:1.85;font-size:1rem;margin-bottom:20px">
                        We know what it takes to build something that actually works — and we built Novyraa because we saw too many great businesses being left behind in the AI era.
                    </p>
                    <p style="color:var(--gt);line-height:1.85;font-size:1rem;font-weight:600">
                        That changes now.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
