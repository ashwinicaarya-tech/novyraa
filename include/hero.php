<?php

/**
 * Hero Section - Landing Page Hero Content
 */
?>
<!-- HERO -->
<section id="hero">
    <div class="aur aur-a" style="top:-80px;left:-120px"></div>
    <div class="aur aur-b" style="top:180px;right:-180px"></div>
    <div class="aur aur-a" style="bottom:-80px;left:45%;transform:translateX(-50%);opacity:.4"></div>
    <div class="container position-relative" style="z-index:2">
        <div class="text-center">
            <div class="afu" style="animation-delay:.05s"><span class="hbadge"><span class="bdot"></span>AI-Powered Business Enablement</span></div>
            <h1 class="h1 afu" style="animation-delay:.12s">Your business,<span class="gt">&nbsp;powered by AI</span></h1>
            <p class="mx-auto afu" style="max-width:580px;font-size:clamp(.95rem,1.8vw,1.2rem);color:var(--tx2);margin-bottom:36px;animation-delay:.2s">Novyraa helps businesses attract more customers, reduce costs, and grow faster — with AI tools built for the real world.</p>
            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap afu" style="animation-delay:.28s">
                <button class="bgrd btn px-4 py-3 fs-6" data-bs-toggle="offcanvas" data-bs-target="#lofc" onclick="swTab('signup')">Book a Free Growth Call →</button>
                <a href="https://www.youtube.com/watch?v=ScMzIvxBSi4" class="boc btn px-4 py-3 fs-6 vidpop"><i class="fa-solid fa-circle-play me-2" style="color:var(--pur)"></i>Watch Demo</a>
            </div>
        </div>
        <!-- <div class="row justify-content-center mt-5">
            <div class="col-lg-11 adi">
                <div class="dwrap">
                    <div class="dtbar"><span class="dd" style="background:#ff5f57"></span><span class="dd" style="background:#ffbd2e"></span><span class="dd" style="background:#28c840"></span><span class="ms-auto me-auto" style="font-size:.76rem;color:var(--tx3)">Novyraa Dashboard – nexus.ai/dashboard</span></div>
                    <div class="dgrid">
                        <div class="dside">
                            <div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);padding:0 10px 10px;font-weight:700">Overview</div>
                            <button class="dsi on"><i class="fa-solid fa-gauge-high"></i> Dashboard</button>
                            <button class="dsi"><i class="fa-solid fa-robot"></i> Agents</button>
                            <button class="dsi"><i class="fa-solid fa-chart-line"></i> Analytics</button>
                            <button class="dsi"><i class="fa-regular fa-comments"></i> Conversations</button>
                            <button class="dsi"><i class="fa-solid fa-bolt"></i> Automations</button>
                        </div>
                        <div class="p-3">
                            <div class="row g-2 mb-3">
                                <div class="col-6 col-sm-3">
                                    <div class="stpill">
                                        <div style="font-size:1.4rem;font-weight:700" class="gt">24.8K</div>
                                        <div style="font-size:.67rem;color:var(--tx3)">AI Conversations</div>
                                        <div style="font-size:.67rem;color:#34d399;font-weight:600"><i class="fa-solid fa-caret-up me-1"></i>18.4%</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="stpill">
                                        <div style="font-size:1.4rem;font-weight:700">98.2%</div>
                                        <div style="font-size:.67rem;color:var(--tx3)">Resolution Rate</div>
                                        <div style="font-size:.67rem;color:#34d399;font-weight:600"><i class="fa-solid fa-caret-up me-1"></i>3.1%</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="stpill">
                                        <div style="font-size:1.4rem;font-weight:700">1.4s</div>
                                        <div style="font-size:.67rem;color:var(--tx3)">Avg Response</div>
                                        <div style="font-size:.67rem;color:#60a5fa;font-weight:600"><i class="fa-solid fa-caret-down me-1"></i>0.3s</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="stpill">
                                        <div style="font-size:1.4rem;font-weight:700">$18.2K</div>
                                        <div style="font-size:.67rem;color:var(--tx3)">Cost Saved</div>
                                        <div style="font-size:.67rem;color:#34d399;font-weight:600"><i class="fa-solid fa-caret-up me-1"></i>31%</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-7">
                                    <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:14px">
                                        <div style="font-size:.73rem;color:var(--tx3);margin-bottom:10px;font-weight:600"><i class="fa-solid fa-chart-bar me-1"></i>Agent Activity – Last 7 days</div>
                                        <div style="display:flex;align-items:flex-end;gap:5px;height:76px">
                                            <div class="bbar" style="height:45%"></div>
                                            <div class="bbar" style="height:72%"></div>
                                            <div class="bbar" style="height:55%"></div>
                                            <div class="bbar" style="height:88%"></div>
                                            <div class="bbar" style="height:63%"></div>
                                            <div class="bbar" style="height:95%"></div>
                                            <div class="bbar" style="height:78%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-2" style="font-size:.62rem;color:var(--tx3)"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:12px;height:100%;display:flex;flex-direction:column;gap:8px">
                                        <div style="font-size:.71rem;color:var(--tx3);font-weight:600"><span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--pur);box-shadow:0 0 6px var(--pur);margin-right:6px;animation:bpls 2s infinite"></span>Live Agent</div>
                                        <div class="cbbl cbus">Summarize today's tickets</div>
                                        <div class="cbbl cbai"><strong>47 tickets.</strong> 38 AI-resolved (81%). Top: billing (23%).</div>
                                        <div style="display:flex;gap:4px;padding:8px 12px">
                                            <div class="tdot"></div>
                                            <div class="tdot" style="animation-delay:.15s"></div>
                                            <div class="tdot" style="animation-delay:.3s"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</section>