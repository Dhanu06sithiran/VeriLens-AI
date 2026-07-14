@extends('layouts.user')

@section('content')
<div class="animate-fade-in">

    <!-- ── Hero Header ───────────────────────────────────────────────── -->
    <div style="background: linear-gradient(135deg, #2563EB 0%, #1E40AF 60%, #0EA5E9 100%); border-radius: 20px; padding: 48px 40px; margin-bottom: 36px; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -30px; right: -30px; width: 200px; height: 200px; background: rgba(255,255,255,0.06); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -20px; width: 160px; height: 160px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
        <div style="position: relative; z-index: 1;">
            <div style="font-size: 2.8rem; margin-bottom: 12px;">🛡️</div>
            <h1 style="color: #fff; font-size: 2rem; font-weight: 800; margin-bottom: 12px; line-height: 1.2;">Fake News Awareness Hub</h1>
            <p style="color: rgba(255,255,255,0.85); font-size: 1.05rem; max-width: 620px; line-height: 1.7; margin-bottom: 24px;">
                In the digital age, misinformation spreads faster than truth. This hub is designed to help you understand, identify, and combat fake news effectively.
            </p>
            <a href="/user/analyze" class="btn-primary" style="text-decoration: none; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.5); backdrop-filter: blur(4px); padding: 12px 28px; font-size: 0.95rem; border-radius: 10px; color: #fff; box-shadow: none;">
                🔍 Verify News Now
            </a>
        </div>
    </div>

    <!-- ── Section 1: Why VeriLens AI Was Created ──────────────────────── -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 28px; border-left: 5px solid #2563EB;">
        <div style="display: flex; align-items: flex-start; gap: 20px;">
            <div style="background: rgba(37,99,235,0.1); border-radius: 12px; padding: 14px; flex-shrink: 0;">
                <span style="font-size: 2rem;">🌐</span>
            </div>
            <div>
                <h2 style="color: #1E2D4E; font-size: 1.4rem; font-weight: 700; margin-bottom: 12px;">Why VeriLens AI Was Created</h2>
                <p style="color: #4B5563; line-height: 1.8; font-size: 1rem; margin-bottom: 12px;">
                    VeriLens AI was built in response to the growing crisis of misinformation across the internet, especially in South Asia. With the rise of social media, unverified news stories can reach millions of people within minutes — causing panic, division, and real-world harm.
                </p>
                <p style="color: #4B5563; line-height: 1.8; font-size: 1rem;">
                    Our mission is to empower every citizen with the tools to verify news credibility using advanced AI — making truth accessible, fast, and free. We believe an informed society is a safe society.
                </p>
            </div>
        </div>
    </div>

    <!-- ── Section 2: Why It's Important ─────────────────────────────── -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 28px; border-left: 5px solid #EF4444;">
        <div style="display: flex; align-items: flex-start; gap: 20px;">
            <div style="background: rgba(239,68,68,0.08); border-radius: 12px; padding: 14px; flex-shrink: 0;">
                <span style="font-size: 2rem;">⚠️</span>
            </div>
            <div>
                <h2 style="color: #1E2D4E; font-size: 1.4rem; font-weight: 700; margin-bottom: 12px;">Why Fighting Fake News Is Critical</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 8px;">
                    <div style="background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15); border-radius: 10px; padding: 18px;">
                        <div style="font-size: 1.4rem; margin-bottom: 8px;">📱</div>
                        <h4 style="color: #1E2D4E; font-size: 0.95rem; margin-bottom: 6px; font-weight: 600;">Viral Speed</h4>
                        <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.5;">False stories spread 6× faster than accurate news on social platforms.</p>
                    </div>
                    <div style="background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15); border-radius: 10px; padding: 18px;">
                        <div style="font-size: 1.4rem; margin-bottom: 8px;">🗳️</div>
                        <h4 style="color: #1E2D4E; font-size: 0.95rem; margin-bottom: 6px; font-weight: 600;">Political Impact</h4>
                        <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.5;">Misinformation influences elections, public policy, and social stability.</p>
                    </div>
                    <div style="background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15); border-radius: 10px; padding: 18px;">
                        <div style="font-size: 1.4rem; margin-bottom: 8px;">🧠</div>
                        <h4 style="color: #1E2D4E; font-size: 0.95rem; margin-bottom: 6px; font-weight: 600;">Cognitive Bias</h4>
                        <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.5;">Repeated false information can be mistaken for fact, shaping how people think and act.</p>
                    </div>
                    <div style="background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15); border-radius: 10px; padding: 18px;">
                        <div style="font-size: 1.4rem; margin-bottom: 8px;">🏥</div>
                        <h4 style="color: #1E2D4E; font-size: 0.95rem; margin-bottom: 6px; font-weight: 600;">Health Risks</h4>
                        <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.5;">Health misinformation can lead to dangerous decisions that put lives at risk.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Section 3 & 4: How to Identify + Warning Signs ────────────── -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px;">

        <!-- How to Identify -->
        <div class="glass-panel" style="padding: 32px;">
            <h3 style="color: #1E2D4E; margin-bottom: 20px; font-size: 1.25rem; font-weight: 700;">🔍 How to Identify Fake News</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px;">
                    <div style="background: rgba(37,99,235,0.1); border-radius: 6px; padding: 6px 10px; font-size: 0.8rem; font-weight: 700; color: #2563EB; flex-shrink: 0;">01</div>
                    <div>
                        <strong style="color: #1E2D4E; font-size: 0.9rem;">Check the Source</strong>
                        <p style="color: #6B7280; font-size: 0.85rem; margin: 3px 0 0; line-height: 1.5;">Is it a credible, well-known news organization? Look at the URL carefully.</p>
                    </div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px;">
                    <div style="background: rgba(37,99,235,0.1); border-radius: 6px; padding: 6px 10px; font-size: 0.8rem; font-weight: 700; color: #2563EB; flex-shrink: 0;">02</div>
                    <div>
                        <strong style="color: #1E2D4E; font-size: 0.9rem;">Read Beyond the Headline</strong>
                        <p style="color: #6B7280; font-size: 0.85rem; margin: 3px 0 0; line-height: 1.5;">Sensational headlines often don't match the actual article content.</p>
                    </div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px;">
                    <div style="background: rgba(37,99,235,0.1); border-radius: 6px; padding: 6px 10px; font-size: 0.8rem; font-weight: 700; color: #2563EB; flex-shrink: 0;">03</div>
                    <div>
                        <strong style="color: #1E2D4E; font-size: 0.9rem;">Check the Author</strong>
                        <p style="color: #6B7280; font-size: 0.85rem; margin: 3px 0 0; line-height: 1.5;">Is the author a real, credible journalist? Search for their other work.</p>
                    </div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="background: rgba(37,99,235,0.1); border-radius: 6px; padding: 6px 10px; font-size: 0.8rem; font-weight: 700; color: #2563EB; flex-shrink: 0;">04</div>
                    <div>
                        <strong style="color: #1E2D4E; font-size: 0.9rem;">Cross-Reference</strong>
                        <p style="color: #6B7280; font-size: 0.85rem; margin: 3px 0 0; line-height: 1.5;">Are other reputable outlets reporting the same story with the same facts?</p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Warning Signs -->
        <div class="glass-panel" style="padding: 32px;">
            <h3 style="color: #EF4444; margin-bottom: 20px; font-size: 1.25rem; font-weight: 700;">⚠️ Common Warning Signs</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 14px; padding: 12px; background: rgba(239,68,68,0.05); border-radius: 8px; border: 1px solid rgba(239,68,68,0.12);">
                    <span style="font-size: 1rem; flex-shrink: 0;">🔴</span>
                    <p style="color: #4B5563; font-size: 0.875rem; margin: 0; line-height: 1.5;">Excessive use of punctuation (!!!) and ALL CAPS in headlines.</p>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 14px; padding: 12px; background: rgba(239,68,68,0.05); border-radius: 8px; border: 1px solid rgba(239,68,68,0.12);">
                    <span style="font-size: 1rem; flex-shrink: 0;">🔴</span>
                    <p style="color: #4B5563; font-size: 0.875rem; margin: 0; line-height: 1.5;">Unprofessional design or slightly altered domain names (e.g., .com.co).</p>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 14px; padding: 12px; background: rgba(239,68,68,0.05); border-radius: 8px; border: 1px solid rgba(239,68,68,0.12);">
                    <span style="font-size: 1rem; flex-shrink: 0;">🔴</span>
                    <p style="color: #4B5563; font-size: 0.875rem; margin: 0; line-height: 1.5;">Images that look manipulated or are being used out of context. Use reverse image search.</p>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 10px; padding: 12px; background: rgba(239,68,68,0.05); border-radius: 8px; border: 1px solid rgba(239,68,68,0.12);">
                    <span style="font-size: 1rem; flex-shrink: 0;">🔴</span>
                    <p style="color: #4B5563; font-size: 0.875rem; margin: 0; line-height: 1.5;">The story triggers intense anger or fear — fake news is designed to provoke strong emotions.</p>
                </li>
            </ul>
        </div>
    </div>

    <!-- ── Section 5: How to Stay Safe ──────────────────────────────── -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 28px;">
        <h2 style="color: #1E2D4E; font-size: 1.4rem; font-weight: 700; margin-bottom: 8px;">🔒 How to Stay Safe & Aware Online</h2>
        <p style="color: #6B7280; font-size: 0.95rem; margin-bottom: 24px; line-height: 1.7;">Follow these habits to protect yourself and your community from the dangers of misinformation.</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">🧘</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Pause Before Sharing</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Take 30 seconds to evaluate any news before sharing. If it feels too outrageous to be true, it probably is.</p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">🔬</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Use Fact-Checkers</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Consult fact-checking sites like Snopes, PolitiFact, FactCheck.org, and AFP Fact Check before believing a story.</p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">🤖</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Use VeriLens AI</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Submit any article URL or text to VeriLens AI's AI engine for instant credibility analysis using our global database.</p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">📚</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Stay Media Literate</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Regularly read diverse, credible sources. Understanding how media works makes you much harder to deceive.</p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">👨‍👩‍👧</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Educate Your Network</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Share awareness resources with friends and family. The fight against misinformation starts at the community level.</p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(14,165,233,0.04)); border: 1px solid rgba(37,99,235,0.14); border-radius: 12px; padding: 22px;">
                <div style="font-size: 1.6rem; margin-bottom: 10px;">🔔</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 600; margin-bottom: 8px;">Report Fake News</h4>
                <p style="color: #6B7280; font-size: 0.875rem; line-height: 1.6;">Use platform reporting tools to flag misinformation on social media. Every report helps limit its spread.</p>
            </div>
        </div>
    </div>

    <!-- ── Section 6: Best Practices Before Sharing ─────────────────── -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 28px; background: linear-gradient(135deg, rgba(37,99,235,0.04), rgba(14,165,233,0.03));">
        <h2 style="color: #1E2D4E; font-size: 1.4rem; font-weight: 700; margin-bottom: 8px;">🛡️ Best Practices Before Sharing Any News</h2>
        <p style="color: #6B7280; font-size: 0.95rem; margin-bottom: 24px;">Run through this quick checklist before you share anything online.</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
            <div style="background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #E5EAF3; text-align: center; box-shadow: 0 2px 8px rgba(30,45,78,0.06);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">1️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 0.9rem; font-weight: 700; margin-bottom: 6px;">Pause & Think</h4>
                <p style="color: #6B7280; font-size: 0.82rem; line-height: 1.5;">Don't react immediately. Take a breath and evaluate logically.</p>
            </div>
            <div style="background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #E5EAF3; text-align: center; box-shadow: 0 2px 8px rgba(30,45,78,0.06);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">2️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 0.9rem; font-weight: 700; margin-bottom: 6px;">Verify the Source</h4>
                <p style="color: #6B7280; font-size: 0.82rem; line-height: 1.5;">Check the website URL, publication date, and author credentials.</p>
            </div>
            <div style="background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #E5EAF3; text-align: center; box-shadow: 0 2px 8px rgba(30,45,78,0.06);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">3️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 0.9rem; font-weight: 700; margin-bottom: 6px;">Search for Confirmation</h4>
                <p style="color: #6B7280; font-size: 0.82rem; line-height: 1.5;">Are multiple trusted news agencies covering this story?</p>
            </div>
            <div style="background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #E5EAF3; text-align: center; box-shadow: 0 2px 8px rgba(30,45,78,0.06);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">4️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 0.9rem; font-weight: 700; margin-bottom: 6px;">Run VeriLens AI</h4>
                <p style="color: #6B7280; font-size: 0.82rem; line-height: 1.5;">Paste the URL or text into VeriLens AI and get an instant AI verdict.</p>
            </div>
            <div style="background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #E5EAF3; text-align: center; box-shadow: 0 2px 8px rgba(30,45,78,0.06);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">5️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 0.9rem; font-weight: 700; margin-bottom: 6px;">Share Responsibly</h4>
                <p style="color: #6B7280; font-size: 0.82rem; line-height: 1.5;">Only share after verifying. Add context when appropriate.</p>
            </div>
        </div>
    </div>

    <!-- ── CTA ───────────────────────────────────────────────────────── -->
    <div style="background: linear-gradient(135deg, #2563EB, #1E40AF); border-radius: 16px; padding: 36px; text-align: center;">
        <h3 style="color: #fff; font-size: 1.5rem; font-weight: 700; margin-bottom: 10px;">Ready to Verify a News Story?</h3>
        <p style="color: rgba(255,255,255,0.8); font-size: 0.95rem; margin-bottom: 24px; line-height: 1.6;">Use VeriLens AI's AI to instantly fact-check any article by URL, text, or image.</p>
        <a href="/user/analyze" style="text-decoration: none; background: #fff; color: #2563EB; font-weight: 700; padding: 13px 36px; border-radius: 10px; font-size: 0.95rem; display: inline-block; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15);">
            🔍 Start Analyzing Now
        </a>
    </div>

</div>
@endsection
