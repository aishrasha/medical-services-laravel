{{-- @php
    $result = session('result');
    $uploadedFile = session('uploadedFile');
    $statusClass = [
        'low' => 'risk',
        'high' => 'risk',
        'critical' => 'critical',
        'normal' => 'normal',
        'not_applicable' => 'muted',
        'unclear' => 'muted',
    ];
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Government Hospital Medical AI Assistant</title>
    <style>
        :root {
            --ink: #17211f;
            --muted: #5a6864;
            --line: #d9e4df;
            --soft: #f2f7f4;
            --paper: #ffffff;
            --green: #0f6b5d;
            --green-dark: #10443d;
            --teal: #dff4ee;
            --yellow: #f5c84c;
            --red: #b72f25;
            --red-soft: #fff0ee;
            --blue: #315f8f;
            --blue-soft: #edf5ff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background: #eaf2ee;
            line-height: 1.5;
        }

        button, input, select, textarea { font: inherit; }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 330px minmax(0, 1fr);
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 28px;
            padding: 28px;
            color: #f8fffc;
            background: var(--green-dark);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mark {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            border: 2px solid rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            font-weight: 900;
        }

        .brand strong { display: block; font-size: 17px; }
        .brand span { color: #bddbd4; font-size: 13px; }

        h1 {
            margin: 0 0 12px;
            max-width: 11ch;
            font-size: 42px;
            line-height: 1.02;
            letter-spacing: 0;
        }

        p { margin-top: 0; }

        .intro { color: #d8eee8; }

        .quick-links {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .quick-links li {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            color: #d9eee8;
            font-size: 14px;
        }

        .content {
            min-width: 0;
            padding: 24px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 28px;
        }

        .language {
            display: flex;
            gap: 8px;
            color: var(--muted);
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(300px, 410px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .panel, .upload-card, .result-card {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--paper);
        }

        .upload-card { padding: 20px; }

        .field { display: grid; gap: 8px; margin-bottom: 16px; }
        .field label { font-weight: 800; }
        .hint { color: var(--muted); font-size: 13px; }

        select, textarea, input[type="file"] {
            width: 100%;
            border: 1px solid #cbd8d2;
            border-radius: 8px;
            background: #fbfdfc;
            color: var(--ink);
        }

        select, textarea { padding: 12px; }
        textarea { min-height: 92px; resize: vertical; }
        input[type="file"] { padding: 10px; }

        .btn {
            display: inline-flex;
            width: 100%;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 8px;
            background: var(--yellow);
            color: #1d2723;
            cursor: pointer;
            font-weight: 900;
        }

        .btn svg { width: 19px; height: 19px; }

        .errors {
            margin: 0 0 16px;
            padding: 12px 14px;
            border: 1px solid #e8aaa4;
            border-radius: 8px;
            background: var(--red-soft);
            color: var(--red);
            font-weight: 700;
        }

        .notice {
            margin-top: 16px;
            padding: 14px;
            border-left: 4px solid var(--blue);
            background: var(--blue-soft);
            color: #244666;
        }

        .notice strong { display: block; margin-bottom: 4px; }

        .empty {
            display: grid;
            min-height: 520px;
            place-content: center;
            padding: 40px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 92px;
            height: 92px;
            margin: 0 auto 20px;
            place-items: center;
            border: 12px solid #cfe7df;
            border-top-color: var(--green);
            border-radius: 50%;
        }

        .empty h3 { margin: 0 0 8px; font-size: 26px; }
        .empty p { max-width: 560px; color: var(--muted); }

        .result-stack { display: grid; gap: 14px; }

        .alert {
            padding: 14px 16px;
            border-left: 4px solid var(--red);
            border-radius: 8px;
            background: var(--red-soft);
        }

        .alert h3, .result-card h3 { margin: 0 0 10px; }

        .summary-band {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .metric {
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--paper);
        }

        .metric span {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .metric strong { overflow-wrap: anywhere; }

        .result-card { padding: 18px; }

        ul { margin: 0; padding-left: 20px; }
        li + li { margin-top: 7px; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e8eeeb;
            text-align: left;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
        }

        .badge {
            display: inline-flex;
            min-width: 84px;
            justify-content: center;
            padding: 4px 8px;
            border-radius: 999px;
            background: #edf1ef;
            color: #4f625c;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .badge.normal { background: #ddf3e7; color: #236744; }
        .badge.risk { background: #fff1c4; color: #7a5310; }
        .badge.critical { background: #ffe0dc; color: var(--red); }

        .footer-note {
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 980px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { padding: 22px; }
            h1 { max-width: none; font-size: 34px; }
            .grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 680px) {
            .content { padding: 16px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .summary-band { grid-template-columns: 1fr; }
            .empty { min-height: 360px; padding: 24px; }
        }
    </style>
</head>
<body>
<main class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="mark">MS</div>
            <div>
                <strong>Medical Services AI</strong>
                <span>Government hospital support</span>
            </div>
        </div>

        <section>
            <h1>Report assistant</h1>
            <p class="intro">For public hospital counters, OPD desks, lab rooms, and radiology help desks. Upload a report or X-ray and get a safe summary for doctor review.</p>
        </section>

        <ul class="quick-links">
            <li>Reads lab reports, discharge summaries, prescriptions, and X-ray images.</li>
            <li>Highlights critical values and recommends the right hospital department.</li>
            <li>Always asks patients to consult a qualified doctor or specialist.</li>
        </ul>

        <p class="intro">Emergency symptoms or critical results should go directly to emergency care.</p>
    </aside>

    <section class="content">
        <div class="topbar">
            <div>
                <h2>Patient document review</h2>
                <p class="footer-note">AI-generated help for faster triage and clearer patient communication.</p>
            </div>
        </div>

        <div class="grid">
            <form class="upload-card" method="POST" action="{{ route('medical.analyze') }}" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="errors">{{ $errors->first() }}</div>
                @endif

                <div class="field">
                    <label for="case_type">Document type</label>
                    <select id="case_type" name="case_type" required>
                        <option value="lab_report" @selected(old('case_type') === 'lab_report')>Lab report</option>
                        <option value="xray" @selected(old('case_type') === 'xray')>X-ray image</option>
                        <option value="prescription" @selected(old('case_type') === 'prescription')>Prescription</option>
                        <option value="discharge_summary" @selected(old('case_type') === 'discharge_summary')>Discharge summary</option>
                        <option value="other" @selected(old('case_type') === 'other')>Other medical document</option>
                    </select>
                    <span class="hint">Choose X-ray for chest, limb, spine, dental, or other radiology images.</span>
                </div>

                <div class="field">
                    <label for="medical_file">Upload file</label>
                    <input id="medical_file" name="medical_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                    <span class="hint">PDF, JPG, PNG, or WEBP up to 15 MB.</span>
                </div>

                <div class="field">
                    <label for="patient_note">Optional patient note</label>
                    <textarea id="patient_note" name="patient_note" placeholder="Example: 52-year-old patient, fever for 3 days, chest X-ray requested">{{ old('patient_note') }}</textarea>
                </div>

                <button class="btn" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                    Analyze for doctor review
                </button>

                <div class="notice">
                    <strong>Clinical safety notice</strong>
                    This tool supports hospital staff and patients. It cannot replace a radiologist, pathologist, physician, or emergency doctor.
                </div>
            </form>

            <section>
                @if (! $result)
                    <div class="panel empty">
                        <div class="empty-icon">
                            <svg viewBox="0 0 24 24" width="34" height="34" fill="none" aria-hidden="true">
                                <path d="M8 3h6l4 4v14H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="#0f6b5d" stroke-width="2"/>
                                <path d="M13 3v5h5M9 13h6M9 17h4" stroke="#0f6b5d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3>Upload a medical file</h3>
                        <p>The assistant will show a plain summary, visible values, X-ray review points, urgent flags, and suggested hospital department.</p>
                    </div>
                @else
                    <div class="result-stack">
                        <div class="summary-band">
                            <div class="metric">
                                <span>File</span>
                                <strong>{{ $uploadedFile }}</strong>
                            </div>
                            <div class="metric">
                                <span>Case type</span>
                                <strong>{{ $result['case_type'] }}</strong>
                            </div>
                            <div class="metric">
                                <span>Department</span>
                                <strong>{{ $result['recommended_department'] }}</strong>
                            </div>
                        </div>

                        @if (! empty($result['urgent_flags']))
                            <article class="alert">
                                <h3>Urgent attention</h3>
                                <ul>
                                    @foreach ($result['urgent_flags'] as $flag)
                                        <li>{{ $flag }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        <article class="result-card">
                            <h3>Plain summary</h3>
                            <p>{{ $result['plain_summary'] }}</p>
                            <p class="footer-note">{{ $result['patient_context'] }}</p>
                        </article>

                        <article class="result-card">
                            <h3>What AI can see</h3>
                            <ul>
                                @foreach ($result['what_ai_can_see'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </article>

                        @if (! empty($result['key_findings']))
                            <article class="result-card">
                                <h3>Key findings</h3>
                                <ul>
                                    @foreach ($result['key_findings'] as $finding)
                                        <li>{{ $finding }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        @if (! empty($result['xray_review_points']))
                            <article class="result-card">
                                <h3>X-ray review points</h3>
                                <ul>
                                    @foreach ($result['xray_review_points'] as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        @if (! empty($result['measurements']))
                            <article class="result-card">
                                <h3>Values and measurements</h3>
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Value</th>
                                            <th>Range</th>
                                            <th>Status</th>
                                            <th>Meaning</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($result['measurements'] as $row)
                                            <tr>
                                                <td>{{ $row['name'] }}</td>
                                                <td>{{ $row['value'] }}</td>
                                                <td>{{ $row['reference_range'] }}</td>
                                                <td><span class="badge {{ $statusClass[$row['status']] ?? 'muted' }}">{{ $row['status'] }}</span></td>
                                                <td>{{ $row['simple_meaning'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </article>
                        @endif

                        <article class="result-card">
                            <h3>Questions for specialist</h3>
                            <ul>
                                @foreach ($result['questions_for_specialist'] as $question)
                                    <li>{{ $question }}</li>
                                @endforeach
                            </ul>
                        </article>

                        <article class="result-card">
                            <h3>Next steps at hospital</h3>
                            <ul>
                                @foreach ($result['next_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                        </article>

                        <article class="result-card">
                            <h3>Limitations</h3>
                            <p>{{ $result['limitations'] }}</p>
                            <p class="footer-note">{{ $result['disclaimer'] }}</p>
                        </article>
                    </div>
                @endif
            </section>
        </div>
    </section>
</main>
</body>
</html> --}}

@php
    $result = session('result');
    $uploadedFile = session('uploadedFile');
    $statusClass = [
        'low' => 'risk',
        'high' => 'risk',
        'critical' => 'critical',
        'normal' => 'normal',
        'not_applicable' => 'muted',
        'unclear' => 'muted',
    ];
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Government Hospital Medical AI Assistant</title>
    <style>
        :root {
            --ink: #15201d;
            --muted: #5d6f69;
            --line: #dce8e3;
            --paper: #ffffff;
            --paper-soft: #f7fbf9;
            --green: #0d7768;
            --green-dark: #103f39;
            --mint: #dcf5ee;
            --aqua: #dff6ff;
            --blue: #315f8f;
            --yellow: #f3c54d;
            --orange: #d8872e;
            --red: #b9362c;
            --red-soft: #fff0ee;
            --shadow: 0 24px 70px rgba(16, 63, 57, .13);
            --radius: 8px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 16% 8%, rgba(216, 245, 238, .9), transparent 28%),
                linear-gradient(135deg, #eef7f3 0%, #f8fbfa 44%, #edf6fb 100%);
            line-height: 1.5;
        }

        button, input, select, textarea { font: inherit; }
        button { border: 0; cursor: pointer; }
        svg { display: block; }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 310px minmax(0, 1fr);
        }

        .sidebar {
            position: sticky;
            top: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 26px;
            padding: 26px;
            color: #f9fffd;
            background:
                linear-gradient(155deg, rgba(255, 255, 255, .08), transparent 36%),
                linear-gradient(180deg, #0f443d, #092d29);
            overflow: hidden;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            inset: auto -70px -95px auto;
            width: 210px;
            height: 210px;
            border: 34px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
        }

        .brand, .mini-stat, .step-card, .hero-card, .upload-card, .result-card, .metric, .empty, .alert {
            border-radius: var(--radius);
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mark {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .48);
            background: rgba(255, 255, 255, .1);
            border-radius: var(--radius);
            font-weight: 900;
        }

        .brand strong { display: block; font-size: 17px; }
        .brand span, .sidebar-copy { color: #cbe7e0; }

        .sidebar h1 {
            position: relative;
            z-index: 1;
            margin: 8px 0 10px;
            max-width: 10ch;
            font-size: 42px;
            line-height: 1.03;
            letter-spacing: 0;
        }

        .sidebar-copy {
            position: relative;
            z-index: 1;
            margin: 0;
            font-size: 15px;
        }

        .trust-list {
            position: relative;
            z-index: 1;
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .trust-list li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, .13);
            background: rgba(255, 255, 255, .06);
            border-radius: var(--radius);
            color: #e4f5f0;
            font-size: 14px;
            animation: rise .62s ease both;
        }

        .trust-list li:nth-child(2) { animation-delay: .08s; }
        .trust-list li:nth-child(3) { animation-delay: .16s; }

        .check {
            flex: 0 0 auto;
            display: grid;
            width: 22px;
            height: 22px;
            place-items: center;
            border-radius: 50%;
            background: rgba(243, 197, 77, .18);
            color: var(--yellow);
        }

        .mini-stat {
            position: relative;
            z-index: 1;
            margin-top: auto;
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(255, 255, 255, .08);
        }

        .mini-stat span { display: block; color: #bddbd4; font-size: 13px; }
        .mini-stat strong { display: block; margin-top: 4px; font-size: 22px; }

        .content {
            min-width: 0;
            padding: 24px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 30px;
            line-height: 1.12;
            letter-spacing: 0;
        }

        .topbar p, .footer-note, .hint { color: var(--muted); }
        .topbar p, .footer-note { margin: 6px 0 0; font-size: 14px; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(255, 255, 255, .7);
            color: var(--green-dark);
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #28a745;
            box-shadow: 0 0 0 0 rgba(40, 167, 69, .55);
            animation: pulse 1.8s infinite;
        }

        .work-grid {
            display: grid;
            grid-template-columns: minmax(300px, 410px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .left-rail {
            display: grid;
            gap: 14px;
        }

        .hero-card, .upload-card, .result-card, .metric, .empty, .alert {
            border: 1px solid rgba(220, 232, 227, .95);
            background: rgba(255, 255, 255, .9);
            box-shadow: 0 18px 55px rgba(24, 56, 51, .08);
            backdrop-filter: blur(12px);
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            padding: 18px;
            background: linear-gradient(135deg, #ffffff, #eef9f5);
        }

        .hero-card h3 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .hero-card p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .care-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 16px;
        }

        .step-card {
            min-height: 78px;
            padding: 10px;
            background: #f7fbf9;
            border: 1px solid var(--line);
        }

        .step-card span {
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .step-card strong {
            display: block;
            margin-top: 4px;
            font-size: 14px;
            line-height: 1.25;
        }

        .upload-card {
            padding: 20px;
            animation: rise .55s ease both;
        }

        .field { display: grid; gap: 8px; margin-bottom: 16px; }
        .field label { font-weight: 900; }
        .hint { font-size: 13px; }

        select, textarea, input[type="file"], .file-preview {
            width: 100%;
            border: 1px solid #cbd9d4;
            border-radius: var(--radius);
            background: #fbfdfc;
            color: var(--ink);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        select, textarea { padding: 12px; }
        textarea { min-height: 98px; resize: vertical; }
        input[type="file"] { padding: 10px; }

        select:focus, textarea:focus, input[type="file"]:focus {
            outline: 0;
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(13, 119, 104, .12);
        }

        .file-preview {
            display: none;
            align-items: center;
            gap: 10px;
            margin: -4px 0 16px;
            padding: 12px;
            background: var(--mint);
            color: var(--green-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .file-preview.active {
            display: flex;
            animation: rise .28s ease both;
        }

        .btn {
            position: relative;
            display: inline-flex;
            width: 100%;
            min-height: 54px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            overflow: hidden;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--yellow), #f7d873);
            color: #1d2723;
            font-weight: 950;
            box-shadow: 0 14px 35px rgba(216, 135, 46, .28);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .btn::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-120%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent);
            transition: transform .55s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 42px rgba(216, 135, 46, .32);
        }

        .btn:hover::after { transform: translateX(120%); }
        .btn svg { width: 19px; height: 19px; }

        .btn.loading .btn-label { opacity: .62; }
        .btn.loading svg { animation: spin 1s linear infinite; }

        .errors {
            margin: 0 0 16px;
            padding: 12px 14px;
            border: 1px solid #e8aaa4;
            border-radius: var(--radius);
            background: var(--red-soft);
            color: var(--red);
            font-weight: 800;
        }

        .notice {
            margin-top: 16px;
            padding: 14px;
            border-left: 4px solid var(--blue);
            border-radius: 0 var(--radius) var(--radius) 0;
            background: #edf5ff;
            color: #244666;
            font-size: 14px;
        }

        .notice strong { display: block; margin-bottom: 4px; }

        .empty {
            display: grid;
            min-height: 540px;
            place-content: center;
            padding: 42px;
            text-align: center;
            animation: rise .55s ease both;
        }

        .empty-icon {
            position: relative;
            display: grid;
            width: 104px;
            height: 104px;
            margin: 0 auto 22px;
            place-items: center;
            border: 12px solid #d6ece5;
            border-top-color: var(--green);
            border-radius: 50%;
            animation: float 3.2s ease-in-out infinite;
        }

        .empty-icon::after {
            content: "";
            position: absolute;
            inset: -14px;
            border: 1px solid rgba(13, 119, 104, .18);
            border-radius: 50%;
            animation: ping 2.4s ease-out infinite;
        }

        .empty h3 { margin: 0 0 8px; font-size: 27px; }
        .empty p { max-width: 580px; margin: 0 auto; color: var(--muted); }

        .result-stack {
            display: grid;
            gap: 14px;
            animation: rise .5s ease both;
        }

        .summary-band {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .metric {
            padding: 16px;
        }

        .metric span, th {
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .metric span { display: block; margin-bottom: 6px; }
        .metric strong { overflow-wrap: anywhere; }

        .alert {
            padding: 14px 16px;
            border-left: 4px solid var(--red);
            background: var(--red-soft);
        }

        .result-card {
            padding: 18px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .result-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .alert h3, .result-card h3 { margin: 0 0 10px; }
        .result-card p { margin-top: 0; }

        ul { margin: 0; padding-left: 20px; }
        li + li { margin-top: 7px; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e8eeeb;
            text-align: left;
            vertical-align: top;
        }

        .badge {
            display: inline-flex;
            min-width: 84px;
            justify-content: center;
            padding: 4px 8px;
            border-radius: 999px;
            background: #edf1ef;
            color: #4f625c;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .badge.normal { background: #ddf3e7; color: #236744; }
        .badge.risk { background: #fff1c4; color: #7a5310; }
        .badge.critical { background: #ffe0dc; color: var(--red); }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes ping {
            from { opacity: .9; transform: scale(.88); }
            to { opacity: 0; transform: scale(1.18); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 1080px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar {
                position: relative;
                min-height: auto;
            }
            .sidebar h1 { max-width: none; font-size: 36px; }
            .mini-stat { margin-top: 0; }
            .work-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 720px) {
            .content { padding: 16px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .status-pill { white-space: normal; }
            .summary-band, .care-row { grid-template-columns: 1fr; }
            .empty { min-height: 380px; padding: 26px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
<main class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="mark">MS</div>
            <div>
                <strong>Medical Services AI</strong>
                <span>Government hospital support</span>
            </div>
        </div>

        <section>
            <h1>Report assistant</h1>
            <p class="sidebar-copy">A clearer front desk workflow for medical files, lab reports, prescriptions, discharge summaries, and X-ray images.</p>
        </section>

        <ul class="trust-list">
            <li><span class="check">✓</span><span>Highlights critical values and urgent warning signs for faster triage.</span></li>
            <li><span class="check">✓</span><span>Turns complex reports into plain language for patient communication.</span></li>
            <li><span class="check">✓</span><span>Suggests the right department while keeping doctor review central.</span></li>
        </ul>

        <div class="mini-stat">
            <span>Designed for</span>
            <strong>OPD, lab, radiology, and help desk teams</strong>
        </div>
    </aside>

    <section class="content">
        <div class="topbar">
            <div>
                <h2>Patient document review</h2>
                <p>Upload, analyze, and prepare a doctor-ready summary with clinical safety guardrails.</p>
            </div>
            <div class="status-pill"><span class="pulse-dot"></span> Ready for review</div>
        </div>

        <div class="work-grid">
            <div class="left-rail">
                <article class="hero-card">
                    <h3>Smart triage flow</h3>
                    <p>Built around the real hospital journey: identify the file, read the clinical clues, then guide the patient to the right specialist.</p>
                    <div class="care-row" aria-label="Review steps">
                        <div class="step-card">
                            <span>Step 1</span>
                            <strong>Upload report</strong>
                        </div>
                        <div class="step-card">
                            <span>Step 2</span>
                            <strong>Detect risks</strong>
                        </div>
                        <div class="step-card">
                            <span>Step 3</span>
                            <strong>Doctor review</strong>
                        </div>
                    </div>
                </article>

                <form class="upload-card js-review-form" method="POST" action="{{ route('medical.analyze') }}" enctype="multipart/form-data">
                    @csrf

                    @if ($errors->any())
                        <div class="errors">{{ $errors->first() }}</div>
                    @endif

                    <div class="field">
                        <label for="case_type">Document type</label>
                        <select id="case_type" name="case_type" required>
                            <option value="lab_report" @selected(old('case_type') === 'lab_report')>Lab report</option>
                            <option value="xray" @selected(old('case_type') === 'xray')>X-ray image</option>
                            <option value="prescription" @selected(old('case_type') === 'prescription')>Prescription</option>
                            <option value="discharge_summary" @selected(old('case_type') === 'discharge_summary')>Discharge summary</option>
                            <option value="other" @selected(old('case_type') === 'other')>Other medical document</option>
                        </select>
                        <span class="hint">Choose X-ray for chest, limb, spine, dental, or other radiology images.</span>
                    </div>

                    <div class="field">
                        <label for="medical_file">Upload file</label>
                        <input id="medical_file" class="js-file-input" name="medical_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                        <span class="hint">PDF, JPG, PNG, or WEBP up to 15 MB.</span>
                    </div>

                    <div class="file-preview js-file-preview" aria-live="polite">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true">
                            <path d="M8 3h6l4 4v14H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M13 3v5h5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span class="js-file-name"></span>
                    </div>

                    <div class="field">
                        <label for="patient_note">Optional patient note</label>
                        <textarea id="patient_note" name="patient_note" placeholder="Example: 52-year-old patient, fever for 3 days, chest X-ray requested">{{ old('patient_note') }}</textarea>
                    </div>

                    <button class="btn js-submit-btn" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                        </svg>
                        <span class="btn-label">Analyze for doctor review</span>
                    </button>

                    <div class="notice">
                        <strong>Clinical safety notice</strong>
                        This tool supports hospital staff and patients. It cannot replace a radiologist, pathologist, physician, or emergency doctor.
                    </div>
                </form>
            </div>

            <section>
                @if (! $result)
                    <div class="empty">
                        <div class="empty-icon">
                            <svg viewBox="0 0 24 24" width="36" height="36" fill="none" aria-hidden="true">
                                <path d="M8 3h6l4 4v14H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="#0d7768" stroke-width="2"/>
                                <path d="M13 3v5h5M9 13h6M9 17h4" stroke="#0d7768" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3>Upload a medical file</h3>
                        <p>The assistant will show a plain summary, visible values, X-ray review points, urgent flags, specialist questions, and suggested hospital department.</p>
                    </div>
                @else
                    <div class="result-stack">
                        <div class="summary-band">
                            <div class="metric">
                                <span>File</span>
                                <strong>{{ $uploadedFile }}</strong>
                            </div>
                            <div class="metric">
                                <span>Case type</span>
                                <strong>{{ $result['case_type'] }}</strong>
                            </div>
                            <div class="metric">
                                <span>Department</span>
                                <strong>{{ $result['recommended_department'] }}</strong>
                            </div>
                        </div>

                        @if (! empty($result['urgent_flags']))
                            <article class="alert">
                                <h3>Urgent attention</h3>
                                <ul>
                                    @foreach ($result['urgent_flags'] as $flag)
                                        <li>{{ $flag }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        <article class="result-card">
                            <h3>Plain summary</h3>
                            <p>{{ $result['plain_summary'] }}</p>
                            <p class="footer-note">{{ $result['patient_context'] }}</p>
                        </article>

                        <article class="result-card">
                            <h3>What AI can see</h3>
                            <ul>
                                @foreach ($result['what_ai_can_see'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </article>

                        @if (! empty($result['key_findings']))
                            <article class="result-card">
                                <h3>Key findings</h3>
                                <ul>
                                    @foreach ($result['key_findings'] as $finding)
                                        <li>{{ $finding }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        @if (! empty($result['xray_review_points']))
                            <article class="result-card">
                                <h3>X-ray review points</h3>
                                <ul>
                                    @foreach ($result['xray_review_points'] as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endif

                        @if (! empty($result['measurements']))
                            <article class="result-card">
                                <h3>Values and measurements</h3>
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Value</th>
                                            <th>Range</th>
                                            <th>Status</th>
                                            <th>Meaning</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($result['measurements'] as $row)
                                            <tr>
                                                <td>{{ $row['name'] }}</td>
                                                <td>{{ $row['value'] }}</td>
                                                <td>{{ $row['reference_range'] }}</td>
                                                <td><span class="badge {{ $statusClass[$row['status']] ?? 'muted' }}">{{ $row['status'] }}</span></td>
                                                <td>{{ $row['simple_meaning'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </article>
                        @endif

                        <article class="result-card">
                            <h3>Questions for specialist</h3>
                            <ul>
                                @foreach ($result['questions_for_specialist'] as $question)
                                    <li>{{ $question }}</li>
                                @endforeach
                            </ul>
                        </article>

                        <article class="result-card">
                            <h3>Next steps at hospital</h3>
                            <ul>
                                @foreach ($result['next_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                        </article>

                        <article class="result-card">
                            <h3>Limitations</h3>
                            <p>{{ $result['limitations'] }}</p>
                            <p class="footer-note">{{ $result['disclaimer'] }}</p>
                        </article>
                    </div>
                @endif
            </section>
        </div>
    </section>
</main>

<script>
    const form = document.querySelector('.js-review-form');
    const fileInput = document.querySelector('.js-file-input');
    const filePreview = document.querySelector('.js-file-preview');
    const fileName = document.querySelector('.js-file-name');
    const submitButton = document.querySelector('.js-submit-btn');

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];

        if (!file) {
            filePreview?.classList.remove('active');
            return;
        }

        fileName.textContent = `${file.name} selected`;
        filePreview?.classList.add('active');
    });

    form?.addEventListener('submit', () => {
        submitButton?.classList.add('loading');
        submitButton?.setAttribute('aria-busy', 'true');
    });
</script>
</body>
</html>
