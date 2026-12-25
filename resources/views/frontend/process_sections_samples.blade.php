<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Process Section Samples</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="background:#0a0a0f;">

<section class="prs1-section">
    <div class="container">
        <div class="prs1-header">
            <span class="prs1-eyebrow">How It Works</span>
            <h2 class="prs1-title">Our Simple <span>6-Step</span> Process</h2>
            <p class="prs1-sub">From your first inquiry to program completion, here's what to expect.</p>
        </div>
        @php
        $prs1 = [
            ['n'=>'01','icon'=>'bi-search','title'=>'Explore Programs','desc'=>'Browse our language and professional courses and find the right fit.'],
            ['n'=>'02','icon'=>'bi-send-fill','title'=>'Submit Application','desc'=>'Fill out the online admission form with your details.'],
            ['n'=>'03','icon'=>'bi-clipboard2-check','title'=>'Assessment','desc'=>'Complete a placement test to determine your current level.'],
            ['n'=>'04','icon'=>'bi-patch-check-fill','title'=>'Confirmation','desc'=>'Receive your official seat confirmation and joining details.'],
            ['n'=>'05','icon'=>'bi-credit-card','title'=>'Fee Payment','desc'=>'Complete your registration through our secure payment portal.'],
            ['n'=>'06','icon'=>'bi-people-fill','title'=>'Start Learning','desc'=>'Join your batch and begin your journey with world-class instructors.'],
        ];
        @endphp
        <div class="prs1-track">
            @foreach($prs1 as $s)
            <div class="prs1-step {{ !$loop->last ? 'prs1-step--arrow' : '' }}">
                <div class="prs1-icon"><i class="bi {{ $s['icon'] }}"></i></div>
                <div class="prs1-num">{{ $s['n'] }}</div>
                <h5 class="prs1-step-title">{{ $s['title'] }}</h5>
                <p class="prs1-step-desc">{{ $s['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs2-section">
    <div class="container">
        <div class="prs2-header">
            <span class="prs2-eyebrow">Admission Journey</span>
            <h2 class="prs2-title">Your Path to Enrollment</h2>
        </div>
        @php
        $prs2 = [
            ['n'=>'1','title'=>'Choose Your Course','desc'=>'Select the language or program that aligns with your goals.','icon'=>'bi-mortarboard'],
            ['n'=>'2','title'=>'Register Online','desc'=>'Quick 5-minute form, no paperwork required.','icon'=>'bi-pencil-square'],
            ['n'=>'3','title'=>'Attend Assessment','desc'=>'A short placement test helps us group you correctly.','icon'=>'bi-file-earmark-check'],
            ['n'=>'4','title'=>'Get Your Schedule','desc'=>'Receive your batch timetable and instructor details.','icon'=>'bi-calendar3'],
            ['n'=>'5','title'=>'Pay & Confirm','desc'=>'Complete fee payment to lock in your seat.','icon'=>'bi-shield-check'],
            ['n'=>'6','title'=>'Begin Classes','desc'=>'Show up and start learning on Day 1.','icon'=>'bi-stars'],
        ];
        @endphp
        <div class="prs2-timeline">
            <div class="prs2-line"></div>
            @foreach($prs2 as $s)
            <div class="prs2-node {{ $loop->even ? 'prs2-node--below' : '' }}">
                <div class="prs2-dot">{{ $s['n'] }}</div>
                <div class="prs2-connector"></div>
                <div class="prs2-card">
                    <i class="bi {{ $s['icon'] }} prs2-card-icon"></i>
                    <h6 class="prs2-card-title">{{ $s['title'] }}</h6>
                    <p class="prs2-card-desc">{{ $s['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs3-section">
    <div class="container">
        <div class="prs3-header">
            <span class="prs3-eyebrow">Recruitment Process</span>
            <h2 class="prs3-title">How We Hire <span>For You</span></h2>
            <p class="prs3-sub">A structured end-to-end talent delivery process.</p>
        </div>
        @php
        $prs3 = [
            ['n'=>'01','title'=>'Understand Your Needs','desc'=>'We begin with a detailed consultation to understand your role requirements, team culture, and timelines.','icon'=>'bi-chat-dots-fill','color'=>'#1a6fc4'],
            ['n'=>'02','title'=>'Source Candidates','desc'=>'Our sourcing team identifies profiles from our pre-trained talent pool and trusted recruitment networks.','icon'=>'bi-people-fill','color'=>'#0f6e56'],
            ['n'=>'03','title'=>'Screen & Verify','desc'=>'Every candidate undergoes credential verification, skill assessment, and background checks before shortlisting.','icon'=>'bi-shield-fill-check','color'=>'#854f0b'],
            ['n'=>'04','title'=>'Present Shortlist','desc'=>'You receive a curated shortlist with full profiles, video intros, and our team recommendation.','icon'=>'bi-file-earmark-person-fill','color'=>'#993556'],
            ['n'=>'05','title'=>'Interview & Select','desc'=>'We coordinate interviews and provide structured feedback to help you make confident hiring decisions.','icon'=>'bi-camera-video-fill','color'=>'#534ab7'],
            ['n'=>'06','title'=>'Onboarding Support','desc'=>'From offer letters to arrival logistics, we support you and your new hire through a smooth onboarding.','icon'=>'bi-house-check-fill','color'=>'#1a6fc4'],
        ];
        @endphp
        <div class="prs3-list">
            @foreach($prs3 as $s)
            <div class="prs3-item {{ $loop->even ? 'prs3-item--reverse' : '' }}">
                <div class="prs3-item-num">{{ $s['n'] }}</div>
                <div class="prs3-item-line">
                    <div class="prs3-item-dot" style="background:{{ $s['color'] }}"><i class="bi {{ $s['icon'] }}"></i></div>
                    @if(!$loop->last)<div class="prs3-item-connector"></div>@endif
                </div>
                <div class="prs3-item-card">
                    <h5 class="prs3-item-title" style="color:{{ $s['color'] }}">{{ $s['title'] }}</h5>
                    <p class="prs3-item-desc">{{ $s['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs4-section">
    <div class="container">
        <div class="prs4-header">
            <span class="prs4-eyebrow">Event Registration</span>
            <h2 class="prs4-title">Register in <span>Minutes</span></h2>
            <p class="prs4-sub">Follow these steps to secure your place at our next event.</p>
        </div>
        @php
        $prs4 = [
            ['n'=>1,'title'=>'Find Your Event','desc'=>'Browse our upcoming events and select the one that matches your professional interest or learning goal.','tag'=>'Browse','color'=>'#534ab7','bg'=>'#eeedfe','tc'=>'#3c3489'],
            ['n'=>2,'title'=>'Click Register Now','desc'=>'Hit the Register Now button on the event page to open the registration form. It takes less than 2 minutes.','tag'=>'Quick','color'=>'#1a6fc4','bg'=>'#e8f1fb','tc'=>'#0c447c'],
            ['n'=>3,'title'=>'Fill Your Details','desc'=>'Enter your name, email, organization, and any accessibility requirements. All data is kept confidential.','tag'=>'Simple','color'=>'#0f6e56','bg'=>'#e1f5ee','tc'=>'#085041'],
            ['n'=>4,'title'=>'Choose Payment','desc'=>'Select your payment method — online transfer, credit card, or invoice billing. Free events skip this step.','tag'=>'Flexible','color'=>'#ba7517','bg'=>'#faeeda','tc'=>'#633806'],
            ['n'=>5,'title'=>'Get Confirmation','desc'=>'A confirmation email with your ticket, event details, venue map, and calendar invite is sent instantly.','tag'=>'Instant','color'=>'#993556','bg'=>'#fbeaf0','tc'=>'#72243e'],
            ['n'=>6,'title'=>'Attend & Engage','desc'=>'Show up on the day, check in at reception with your confirmation QR code, and make the most of the sessions.','tag'=>'Enjoy','color'=>'#993c1d','bg'=>'#faece7','tc'=>'#712b13'],
        ];
        @endphp
        <div class="prs4-steps">
            @foreach($prs4 as $s)
            <div class="prs4-step">
                <div class="prs4-step-left">
                    <div class="prs4-step-num" style="background:{{ $s['color'] }}">{{ $s['n'] }}</div>
                    @if(!$loop->last)<div class="prs4-step-vline"></div>@endif
                </div>
                <div class="prs4-step-body">
                    <div class="prs4-step-tag" style="background:{{ $s['bg'] }};color:{{ $s['tc'] }}">{{ $s['tag'] }}</div>
                    <h5 class="prs4-step-title">{{ $s['title'] }}</h5>
                    <p class="prs4-step-desc">{{ $s['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs5-section">
    <div class="prs5-bg">
        <div class="container">
            <div class="prs5-header">
                <span class="prs5-eyebrow">Glass Morphism</span>
                <h2 class="prs5-title">Dark Glass <span>Horizontal</span> Flow</h2>
                <p class="prs5-sub">Premium dark-themed process with glassmorphism cards and glowing connectors.</p>
            </div>
            @php
            $prs5 = [
                ['n'=>'01','icon'=>'bi-lightbulb-fill','title'=>'Discovery','desc'=>'Define goals, scope, and success metrics with stakeholders.','glow'=>'#6366f1'],
                ['n'=>'02','icon'=>'bi-pencil-ruler','title'=>'Design','desc'=>'Wireframe, prototype, and validate the user experience flow.','glow'=>'#8b5cf6'],
                ['n'=>'03','icon'=>'bi-code-slash','title'=>'Development','desc'=>'Engineers build with clean architecture and code reviews.','glow'=>'#06b6d4'],
                ['n'=>'04','icon'=>'bi-bug-fill','title'=>'Testing','desc'=>'QA, performance, and security checks before any release.','glow'=>'#10b981'],
                ['n'=>'05','icon'=>'bi-rocket-takeoff-fill','title'=>'Launch','desc'=>'Deploy to production with zero-downtime release pipelines.','glow'=>'#f59e0b'],
                ['n'=>'06','icon'=>'bi-graph-up-arrow','title'=>'Scale','desc'=>'Monitor, iterate, and scale based on real user data.','glow'=>'#ef4444'],
            ];
            @endphp
            <div class="prs5-track">
                @foreach($prs5 as $s)
                <div class="prs5-card" style="--glow:{{ $s['glow'] }}">
                    <div class="prs5-card-top">
                        <span class="prs5-n">{{ $s['n'] }}</span>
                        <div class="prs5-icon-wrap" style="background:{{ $s['glow'] }}22;border:1px solid {{ $s['glow'] }}44">
                            <i class="bi {{ $s['icon'] }}" style="color:{{ $s['glow'] }}"></i>
                        </div>
                    </div>
                    <h5 class="prs5-card-title">{{ $s['title'] }}</h5>
                    <p class="prs5-card-desc">{{ $s['desc'] }}</p>
                    @if(!$loop->last)
                    <div class="prs5-arrow">
                        <i class="bi bi-arrow-right-circle-fill" style="color:{{ $s['glow'] }}"></i>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="prs6-section">
    <div class="container">
        <div class="prs6-header">
            <span class="prs6-eyebrow">Glass Vertical</span>
            <h2 class="prs6-title">Layered <span>Glass</span> Stepper</h2>
            <p class="prs6-sub">Each step reveals deeper into the journey with frosted glass cards stacked vertically.</p>
        </div>
        @php
        $prs6 = [
            ['n'=>1,'icon'=>'bi-person-bounding-box','title'=>'Create Your Profile','desc'=>'Sign up and build your learner profile with your background, goals, and preferred study schedule.','accent'=>'#6366f1'],
            ['n'=>2,'icon'=>'bi-compass-fill','title'=>'Get Matched','desc'=>'Our AI engine matches you with the most suitable program based on your profile and aspirations.','accent'=>'#0ea5e9'],
            ['n'=>3,'icon'=>'bi-camera-video-fill','title'=>'Attend Orientation','desc'=>'Join a live orientation session to meet your instructors, classmates, and understand the curriculum.','accent'=>'#10b981'],
            ['n'=>4,'icon'=>'bi-journal-richtext','title'=>'Start Your Modules','desc'=>'Work through structured modules at your pace with live sessions, assignments, and mentor feedback.','accent'=>'#f59e0b'],
            ['n'=>5,'icon'=>'bi-award-fill','title'=>'Get Certified','desc'=>'Complete all modules, pass your final assessment, and receive your internationally recognized certificate.','accent'=>'#ef4444'],
        ];
        @endphp
        <div class="prs6-wrap">
            <div class="prs6-vline"></div>
            @foreach($prs6 as $s)
            <div class="prs6-item">
                <div class="prs6-dot-wrap">
                    <div class="prs6-dot" style="background:{{ $s['accent'] }};box-shadow:0 0 16px {{ $s['accent'] }}66">
                        <i class="bi {{ $s['icon'] }}"></i>
                    </div>
                </div>
                <div class="prs6-glass-card">
                    <div class="prs6-card-accent" style="background:{{ $s['accent'] }}"></div>
                    <div class="prs6-card-inner">
                        <div class="prs6-step-n" style="color:{{ $s['accent'] }}">Step {{ $s['n'] }}</div>
                        <h5 class="prs6-card-title">{{ $s['title'] }}</h5>
                        <p class="prs6-card-desc">{{ $s['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs7-section">
    <div class="container">
        <div class="prs7-header">
            <span class="prs7-eyebrow">Circular Flow</span>
            <h2 class="prs7-title">The <span>Cycle</span> of Excellence</h2>
            <p class="prs7-sub">A continuous improvement loop that keeps learners progressing and growing.</p>
        </div>
        @php
        $prs7 = [
            ['n'=>1,'icon'=>'bi-search','title'=>'Assess','desc'=>'Evaluate current skills and identify gaps.','color'=>'#6366f1'],
            ['n'=>2,'icon'=>'bi-map-fill','title'=>'Plan','desc'=>'Build a personalized roadmap for growth.','color'=>'#0ea5e9'],
            ['n'=>3,'icon'=>'bi-play-circle-fill','title'=>'Learn','desc'=>'Engage with live sessions, content, and mentors.','color'=>'#10b981'],
            ['n'=>4,'icon'=>'bi-patch-check-fill','title'=>'Practice','desc'=>'Apply knowledge through real-world tasks and projects.','color'=>'#f59e0b'],
            ['n'=>5,'icon'=>'bi-graph-up-arrow','title'=>'Evaluate','desc'=>'Measure progress and update your roadmap.','color'=>'#ef4444'],
            ['n'=>6,'icon'=>'bi-arrow-repeat','title'=>'Repeat','desc'=>'Level up and start the next growth cycle.','color'=>'#8b5cf6'],
        ];
        @endphp
        <div class="prs7-grid">
            @foreach($prs7 as $s)
            <div class="prs7-card">
                <div class="prs7-card-num" style="color:{{ $s['color'] }}">{{ str_pad($s['n'],2,'0',STR_PAD_LEFT) }}</div>
                <div class="prs7-card-icon" style="background:{{ $s['color'] }}18;border:1.5px solid {{ $s['color'] }}33">
                    <i class="bi {{ $s['icon'] }}" style="color:{{ $s['color'] }};font-size:22px"></i>
                </div>
                <h5 class="prs7-card-title">{{ $s['title'] }}</h5>
                <p class="prs7-card-desc">{{ $s['desc'] }}</p>
                @if(!$loop->last)
                <div class="prs7-card-arrow" style="color:{{ $s['color'] }}">
                    <i class="bi bi-chevron-right"></i>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prs8-section">
    <div class="prs8-bg">
        <div class="container">
            <div class="prs8-header">
                <span class="prs8-eyebrow">Premium Dark</span>
                <h2 class="prs8-title">Dark Glass <span>Vertical</span> Timeline</h2>
                <p class="prs8-sub">Ultra-premium dark frosted glass vertical process with glowing line and neon accents.</p>
            </div>
            @php
            $prs8 = [
                ['n'=>'01','title'=>'Initial Consultation','desc'=>'A 30-minute discovery call to understand your business model, workforce needs, and target markets.','icon'=>'bi-telephone-fill','accent'=>'#818cf8','time'=>'Day 1'],
                ['n'=>'02','title'=>'Needs Analysis Report','desc'=>'We deliver a detailed workforce needs analysis with role profiles, skill matrices, and sourcing strategy.','icon'=>'bi-file-earmark-bar-graph-fill','accent'=>'#34d399','time'=>'Day 3-5'],
                ['n'=>'03','title'=>'Talent Sourcing Begins','desc'=>'Our team activates sourcing across our training pipeline, alumni network, and partner institutions.','icon'=>'bi-people-fill','accent'=>'#60a5fa','time'=>'Week 2'],
                ['n'=>'04','title'=>'Screening & Shortlisting','desc'=>'Candidates are assessed on technical skills, language proficiency, and cultural fit for your organization.','icon'=>'bi-funnel-fill','accent'=>'#fb923c','time'=>'Week 3'],
                ['n'=>'05','title'=>'Client Interview Round','desc'=>'You interview the top shortlisted candidates. We facilitate scheduling, briefing, and feedback collection.','icon'=>'bi-camera-video-fill','accent'=>'#f472b6','time'=>'Week 4'],
                ['n'=>'06','title'=>'Offer & Onboarding','desc'=>'We manage the offer, documentation, visa support, and onboarding coordination from start to finish.','icon'=>'bi-briefcase-fill','accent'=>'#a78bfa','time'=>'Week 5-6'],
            ];
            @endphp
            <div class="prs8-timeline">
                <div class="prs8-vline"></div>
                @foreach($prs8 as $s)
                <div class="prs8-item {{ $loop->even ? 'prs8-item--right' : 'prs8-item--left' }}">
                    <div class="prs8-glass-card">
                        <div class="prs8-card-header">
                            <div class="prs8-card-icon" style="background:{{ $s['accent'] }}22;border:1px solid {{ $s['accent'] }}55">
                                <i class="bi {{ $s['icon'] }}" style="color:{{ $s['accent'] }}"></i>
                            </div>
                            <div>
                                <div class="prs8-card-n" style="color:{{ $s['accent'] }}">{{ $s['n'] }}</div>
                                <div class="prs8-card-time">{{ $s['time'] }}</div>
                            </div>
                        </div>
                        <h5 class="prs8-card-title">{{ $s['title'] }}</h5>
                        <p class="prs8-card-desc">{{ $s['desc'] }}</p>
                    </div>
                    <div class="prs8-center-dot" style="background:{{ $s['accent'] }};box-shadow:0 0 20px {{ $s['accent'] }}88"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
* { box-sizing:border-box; }

.prs1-section { padding:80px 0; background:#f8faff; }
.prs1-header { text-align:center; margin-bottom:56px; }
.prs1-eyebrow { display:inline-block; background:#e8f1fb; color:#0c447c; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; }
.prs1-title { font-size:32px; font-weight:800; color:#1a2035; margin-bottom:12px; }
.prs1-title span { color:#1a6fc4; }
.prs1-sub { font-size:15px; color:#718096; max-width:520px; margin:0 auto; }
.prs1-track { display:flex; align-items:stretch; gap:0; overflow-x:auto; padding-bottom:8px; }
.prs1-step { position:relative; background:#fff; border:1.5px solid #e2e8f0; border-radius:12px; padding:28px 20px 24px; flex:1; min-width:150px; text-align:center; display:flex; flex-direction:column; align-items:center; transition:box-shadow .2s,transform .2s; }
.prs1-step:hover { box-shadow:0 8px 24px rgba(26,111,196,.12); transform:translateY(-3px); }
.prs1-step--arrow { margin-right:20px; }
.prs1-step--arrow::after { content:''; position:absolute; right:-20px; top:50%; transform:translateY(-50%); width:0; height:0; border-top:18px solid transparent; border-bottom:18px solid transparent; border-left:20px solid #1a6fc4; z-index:2; }
.prs1-icon { width:52px; height:52px; background:#e8f1fb; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:10px; }
.prs1-icon i { font-size:20px; color:#1a6fc4; }
.prs1-num { font-size:11px; font-weight:800; color:#a0aec0; letter-spacing:1px; text-transform:uppercase; margin-bottom:8px; }
.prs1-step-title { font-size:14px; font-weight:800; color:#1a2035; margin-bottom:8px; }
.prs1-step-desc { font-size:12px; color:#718096; line-height:1.5; margin:0; }
@media(max-width:768px){
    .prs1-track { flex-direction:column; gap:12px; overflow:visible; }
    .prs1-step--arrow { margin-right:0; margin-bottom:20px; }
    .prs1-step--arrow::after { right:auto; top:auto; bottom:-20px; left:50%; transform:translateX(-50%); border-left:18px solid transparent; border-right:18px solid transparent; border-top:20px solid #1a6fc4; border-bottom:none; }
}

.prs2-section { padding:80px 0 100px; background:#fff; }
.prs2-header { text-align:center; margin-bottom:64px; }
.prs2-eyebrow { display:inline-block; background:#e1f5ee; color:#085041; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; }
.prs2-title { font-size:32px; font-weight:800; color:#1a2035; margin:0; }
.prs2-timeline { position:relative; display:flex; justify-content:space-between; align-items:flex-start; padding:0 20px; min-height:280px; }
.prs2-line { position:absolute; top:36px; left:calc(20px + 18px); right:calc(20px + 18px); height:3px; background:#e2e8f0; z-index:0; }
.prs2-node { position:relative; display:flex; flex-direction:column; align-items:center; flex:1; }
.prs2-node--below { margin-top:160px; }
.prs2-node--below .prs2-connector { order:-1; }
.prs2-dot { width:36px; height:36px; border-radius:50%; background:#1d9e75; color:#fff; font-size:14px; font-weight:800; display:flex; align-items:center; justify-content:center; z-index:1; flex-shrink:0; }
.prs2-node:nth-child(2) .prs2-dot{background:#1a6fc4}.prs2-node:nth-child(3) .prs2-dot{background:#534ab7}.prs2-node:nth-child(4) .prs2-dot{background:#ba7517}.prs2-node:nth-child(5) .prs2-dot{background:#d4537e}.prs2-node:nth-child(6) .prs2-dot{background:#0f6e56}
.prs2-connector { width:2px; height:40px; background:#e2e8f0; }
.prs2-card { background:#fff; border:1.5px solid #e2e8f0; border-radius:10px; padding:14px 12px; text-align:center; min-width:0; transition:box-shadow .2s; }
.prs2-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.08); }
.prs2-card-icon { font-size:20px; color:#1a6fc4; display:block; margin-bottom:6px; }
.prs2-card-title { font-size:13px; font-weight:800; color:#1a2035; margin-bottom:4px; }
.prs2-card-desc { font-size:11px; color:#718096; line-height:1.5; margin:0; }
@media(max-width:768px){
    .prs2-timeline{flex-direction:column;align-items:flex-start;padding:0;gap:0}.prs2-line{display:none}.prs2-node{flex-direction:row;align-items:flex-start;gap:16px;width:100%;margin-top:0 !important;padding:0 0 24px}.prs2-connector{display:none}.prs2-card{text-align:left;flex:1}
}

.prs3-section { padding:80px 0; background:#f8faff; }
.prs3-header { text-align:center; margin-bottom:64px; }
.prs3-eyebrow { display:inline-block; background:#faeeda; color:#633806; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; }
.prs3-title { font-size:32px; font-weight:800; color:#1a2035; margin-bottom:12px; }
.prs3-title span { color:#1a6fc4; }
.prs3-sub { font-size:15px; color:#718096; max-width:500px; margin:0 auto; }
.prs3-list { display:flex; flex-direction:column; max-width:780px; margin:0 auto; }
.prs3-item { display:grid; grid-template-columns:80px 60px 1fr; align-items:flex-start; }
.prs3-item--reverse { direction:rtl; }
.prs3-item--reverse > * { direction:ltr; }
.prs3-item-num { font-size:48px; font-weight:900; color:#e2e8f0; line-height:1; padding-top:8px; text-align:right; padding-right:16px; }
.prs3-item--reverse .prs3-item-num { text-align:left; padding-right:0; padding-left:16px; }
.prs3-item-line { display:flex; flex-direction:column; align-items:center; }
.prs3-item-dot { width:48px; height:48px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.prs3-item-dot i { font-size:20px; color:#fff; }
.prs3-item-connector { width:3px; flex:1; min-height:40px; background:#e2e8f0; margin:4px 0; }
.prs3-item-card { background:#fff; border:1.5px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin:0 0 8px 16px; transition:box-shadow .2s; }
.prs3-item--reverse .prs3-item-card { margin:0 16px 8px 0; }
.prs3-item-card:hover { box-shadow:0 6px 24px rgba(0,0,0,.08); }
.prs3-item-title { font-size:16px; font-weight:800; margin-bottom:8px; }
.prs3-item-desc { font-size:13px; color:#718096; line-height:1.7; margin:0; }
@media(max-width:768px){
    .prs3-item{grid-template-columns:48px 48px 1fr}.prs3-item--reverse{direction:ltr}.prs3-item--reverse .prs3-item-card{margin:0 0 8px 16px}
}

.prs4-section { padding:80px 0; background:#fff; }
.prs4-header { text-align:center; margin-bottom:56px; }
.prs4-eyebrow { display:inline-block; background:#eeedfe; color:#3c3489; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; }
.prs4-title { font-size:32px; font-weight:800; color:#1a2035; margin-bottom:12px; }
.prs4-title span { color:#534ab7; }
.prs4-sub { font-size:15px; color:#718096; max-width:480px; margin:0 auto; }
.prs4-steps { max-width:680px; margin:0 auto; }
.prs4-step { display:flex; align-items:flex-start; }
.prs4-step-left { display:flex; flex-direction:column; align-items:center; flex-shrink:0; width:60px; }
.prs4-step-num { width:44px; height:44px; border-radius:50%; color:#fff; font-size:16px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.prs4-step-vline { width:3px; flex:1; min-height:40px; background:#e8edf5; border-radius:2px; margin:6px 0; }
.prs4-step-body { flex:1; padding:0 0 36px 20px; }
.prs4-step-tag { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px; }
.prs4-step-title { font-size:18px; font-weight:800; color:#1a2035; margin-bottom:8px; }
.prs4-step-desc { font-size:14px; color:#718096; line-height:1.75; margin:0; }

.prs5-section { padding:0; }
.prs5-bg { background:#0a0a1a; padding:96px 0; }
.prs5-header { text-align:center; margin-bottom:64px; }
.prs5-eyebrow { display:inline-block; background:rgba(99,102,241,.15); color:#818cf8; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; border:1px solid rgba(99,102,241,.3); }
.prs5-title { font-size:36px; font-weight:800; color:#f1f5f9; margin-bottom:12px; }
.prs5-title span { color:#818cf8; }
.prs5-sub { font-size:15px; color:#94a3b8; max-width:520px; margin:0 auto; }
.prs5-track { display:flex; gap:0; align-items:stretch; overflow-x:auto; padding-bottom:8px; }
.prs5-card { position:relative; flex:1; min-width:160px; background:rgba(255,255,255,.04); backdrop-filter:blur(12px); border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:28px 20px 24px; display:flex; flex-direction:column; transition:border-color .3s,transform .2s; margin-right:48px; }
.prs5-card:last-child { margin-right:0; }
.prs5-card:hover { border-color:var(--glow); transform:translateY(-4px); }
.prs5-card-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
.prs5-n { font-size:11px; font-weight:800; color:#475569; letter-spacing:2px; }
.prs5-icon-wrap { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; }
.prs5-icon-wrap i { font-size:18px; }
.prs5-card-title { font-size:15px; font-weight:800; color:#f1f5f9; margin-bottom:8px; }
.prs5-card-desc { font-size:12px; color:#94a3b8; line-height:1.6; margin:0; flex:1; }
.prs5-arrow { position:absolute; right:-32px; top:50%; transform:translateY(-50%); font-size:22px; z-index:2; }
@media(max-width:768px){
    .prs5-track{flex-direction:column;gap:16px;overflow:visible}.prs5-card{margin-right:0;margin-bottom:40px}.prs5-arrow{right:auto;top:auto;bottom:-32px;left:50%;transform:translateX(-50%) rotate(90deg)}
}

.prs6-section { padding:96px 0; background:#060612; }
.prs6-header { text-align:center; margin-bottom:64px; }
.prs6-eyebrow { display:inline-block; background:rgba(14,165,233,.12); color:#38bdf8; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; border:1px solid rgba(14,165,233,.25); }
.prs6-title { font-size:36px; font-weight:800; color:#f1f5f9; margin-bottom:12px; }
.prs6-title span { color:#38bdf8; }
.prs6-sub { font-size:15px; color:#94a3b8; max-width:500px; margin:0 auto; }
.prs6-wrap { position:relative; max-width:720px; margin:0 auto; padding-left:60px; }
.prs6-vline { position:absolute; left:20px; top:20px; bottom:20px; width:2px; background:linear-gradient(to bottom,#6366f1,#0ea5e9,#10b981,#f59e0b,#ef4444); border-radius:2px; }
.prs6-item { position:relative; display:flex; align-items:flex-start; gap:28px; margin-bottom:40px; }
.prs6-item:last-child { margin-bottom:0; }
.prs6-dot-wrap { position:absolute; left:-48px; top:12px; }
.prs6-dot { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; }
.prs6-dot i { font-size:16px; color:#fff; }
.prs6-glass-card { flex:1; position:relative; background:rgba(255,255,255,.04); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,.08); border-radius:16px; overflow:hidden; transition:border-color .3s,transform .2s; }
.prs6-glass-card:hover { transform:translateX(6px); border-color:rgba(255,255,255,.18); }
.prs6-card-accent { position:absolute; left:0; top:0; bottom:0; width:4px; }
.prs6-card-inner { padding:24px 24px 24px 28px; }
.prs6-step-n { font-size:11px; font-weight:800; letter-spacing:2px; text-transform:uppercase; margin-bottom:6px; }
.prs6-card-title { font-size:17px; font-weight:800; color:#f1f5f9; margin-bottom:8px; }
.prs6-card-desc { font-size:13px; color:#94a3b8; line-height:1.7; margin:0; }
@media(max-width:576px){
    .prs6-wrap{padding-left:48px}.prs6-vline{left:14px}.prs6-dot-wrap{left:-42px}
}

.prs7-section { padding:96px 0; background:#f0f4ff; }
.prs7-header { text-align:center; margin-bottom:64px; }
.prs7-eyebrow { display:inline-block; background:#e0e7ff; color:#3730a3; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; }
.prs7-title { font-size:36px; font-weight:800; color:#0f172a; margin-bottom:12px; }
.prs7-title span { color:#6366f1; }
.prs7-sub { font-size:15px; color:#64748b; max-width:500px; margin:0 auto; }
.prs7-grid { display:grid; grid-template-columns:repeat(6,1fr); gap:0; align-items:start; }
.prs7-card { position:relative; background:#fff; border-radius:20px; padding:28px 20px 24px; text-align:center; border:1.5px solid #e2e8f0; transition:transform .2s,box-shadow .2s; margin:0 6px; }
.prs7-card:hover { transform:translateY(-6px); box-shadow:0 12px 32px rgba(99,102,241,.12); }
.prs7-card-num { font-size:11px; font-weight:800; letter-spacing:2px; margin-bottom:12px; }
.prs7-card-icon { width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 14px; }
.prs7-card-title { font-size:14px; font-weight:800; color:#0f172a; margin-bottom:8px; }
.prs7-card-desc { font-size:12px; color:#64748b; line-height:1.5; margin:0; }
.prs7-card-arrow { position:absolute; right:-18px; top:50%; transform:translateY(-50%); font-size:22px; z-index:2; font-weight:800; }
@media(max-width:1024px){ .prs7-grid{grid-template-columns:repeat(3,1fr);gap:16px}.prs7-card{margin:0}.prs7-card-arrow{display:none} }
@media(max-width:576px){ .prs7-grid{grid-template-columns:repeat(2,1fr)} }

.prs8-section { padding:0; }
.prs8-bg { background:#050510; padding:96px 0; }
.prs8-header { text-align:center; margin-bottom:72px; }
.prs8-eyebrow { display:inline-block; background:rgba(129,140,248,.12); color:#a5b4fc; padding:5px 16px; border-radius:20px; font-size:12px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:12px; border:1px solid rgba(129,140,248,.25); }
.prs8-title { font-size:36px; font-weight:800; color:#f8fafc; margin-bottom:12px; }
.prs8-title span { color:#a78bfa; }
.prs8-sub { font-size:15px; color:#94a3b8; max-width:500px; margin:0 auto; }
.prs8-timeline { position:relative; max-width:900px; margin:0 auto; }
.prs8-vline { position:absolute; left:50%; top:0; bottom:0; width:2px; background:rgba(255,255,255,.08); transform:translateX(-50%); }
.prs8-item { position:relative; display:flex; justify-content:flex-end; margin-bottom:48px; padding-right:calc(50% + 40px); }
.prs8-item--right { justify-content:flex-start; padding-right:0; padding-left:calc(50% + 40px); }
.prs8-glass-card { background:rgba(255,255,255,.04); backdrop-filter:blur(20px); border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:24px; max-width:360px; width:100%; transition:border-color .3s,transform .2s; }
.prs8-glass-card:hover { border-color:rgba(255,255,255,.2); transform:scale(1.02); }
.prs8-card-header { display:flex; align-items:center; gap:14px; margin-bottom:14px; }
.prs8-card-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.prs8-card-icon i { font-size:18px; }
.prs8-card-n { font-size:11px; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
.prs8-card-time { font-size:11px; color:#64748b; font-weight:600; }
.prs8-card-title { font-size:15px; font-weight:800; color:#f1f5f9; margin-bottom:8px; }
.prs8-card-desc { font-size:12px; color:#94a3b8; line-height:1.65; margin:0; }
.prs8-center-dot { position:absolute; left:50%; top:24px; width:14px; height:14px; border-radius:50%; transform:translateX(-50%); border:2px solid #050510; z-index:2; }
@media(max-width:768px){
    .prs8-vline{left:20px}.prs8-item,.prs8-item--right{justify-content:flex-start;padding-right:0;padding-left:52px}.prs8-glass-card{max-width:100%}.prs8-center-dot{left:20px}
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>