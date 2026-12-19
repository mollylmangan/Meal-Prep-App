<?php /* MMPT Macro App — loaded by mmpt-macros.php shortcode */ ?>
<?php $mmpt_assets_url = esc_url( trailingslashit( plugin_dir_url( __FILE__ ) ) . 'assets/' ); ?>
<!-- Life Time brand fonts, served from this plugin's own /assets/lt-fonts/ folder. -->
<style>
  @font-face { font-family: 'LT Serif'; src: url('<?php echo $mmpt_assets_url; ?>lt-fonts/LTSerif-Book.otf') format('opentype'); font-weight: 400; font-style: normal; font-display: swap; }
  @font-face { font-family: 'LT Serif'; src: url('<?php echo $mmpt_assets_url; ?>lt-fonts/LTSerif-Semibold.otf') format('opentype'); font-weight: 600; font-style: normal; font-display: swap; }
  @font-face { font-family: 'LT Sans'; src: url('<?php echo $mmpt_assets_url; ?>lt-fonts/LTSans-Regular.otf') format('opentype'); font-weight: 400; font-style: normal; font-display: swap; }
  @font-face { font-family: 'LT Sans'; src: url('<?php echo $mmpt_assets_url; ?>lt-fonts/LTSans-Semibold.otf') format('opentype'); font-weight: 600; font-style: normal; font-display: swap; }
</style>
<style>
  :root {
    /* Life Time palette: Chalk, Shell, Dune, Platinum, Charcoal, Sky */
    --bg: #F2EDE6; --text: #313131; --text-light: #6E7275;
    --cream: #E0DBCF; --warm-white: #FBF7F2;
    --accent: #7098C6; --accent-light: #C7D7E8; --accent-dark: #4D77A3;
    --green: #6b8c6e; --green-light: #c8d9c9;
    --border: #D9D2C4; --shadow: rgba(49,49,49,0.08); --card-bg: #ffffff;
    --red: #c94a4a; --red-light: #fef0f0;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: 'LT Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; line-height: 1.6; min-height: 100vh; padding-bottom: 80px; }

  /* ── APP SHELL ──────────────────────────────────────────────────────────── */
  .app-header {
    background: var(--warm-white); border-bottom: 1px solid var(--border);
    padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 12px var(--shadow);
  }
  .logo { font-family: 'LT Serif', Georgia, serif; font-size: 18px; font-weight: 700; color: var(--text); letter-spacing: -0.5px; }
  .logo span { color: var(--accent); }
  .header-right { display: flex; align-items: center; gap: 12px; }
  .settings-btn { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text-light); }

  .bottom-nav {
    position: fixed; bottom: 0; left: 0; right: 0; background: var(--warm-white);
    border-top: 1px solid var(--border); display: flex; z-index: 200;
    box-shadow: 0 -2px 12px var(--shadow); padding-bottom: env(safe-area-inset-bottom, 0);
  }
  .nav-tab {
    flex: 1; display: flex; flex-direction: column; align-items: center; gap: 3px;
    padding: 10px 4px 8px; border: none; background: none; cursor: pointer;
    font-size: 10px; font-weight: 600; color: var(--text-light); transition: color 0.2s;
    letter-spacing: 0.5px; text-transform: uppercase;
  }
  .nav-tab.active { color: var(--accent); }
  .nav-tab .nav-icon { font-size: 22px; line-height: 1; }
  .nav-tab .nav-label { line-height: 1; }

  /* ── MAIN CONTENT ───────────────────────────────────────────────────────── */
  .main-content { max-width: 480px; margin: 0 auto; padding: 0 16px; }

  /* ── TDEE CALCULATOR ────────────────────────────────────────────────────── */
  .calc-card {
    background: var(--warm-white); border: 1px solid var(--border);
    border-radius: 16px; margin: 20px 0; overflow: hidden;
    box-shadow: 0 2px 12px var(--shadow);
  }
  .calc-header {
    padding: 24px 24px 0; display: flex; align-items: center; justify-content: space-between;
  }
  .calc-header h2 {
    font-family: 'LT Serif', Georgia, serif; font-size: 20px; font-weight: 400; color: var(--text);
  }
  .skip-btn {
    font-size: 13px; color: var(--accent); background: none; border: none;
    cursor: pointer; font-weight: 600; text-decoration: underline;
    text-underline-offset: 2px;
  }
  .calc-subtitle {
    padding: 6px 24px 20px; font-size: 13px; color: var(--text-light); line-height: 1.5;
  }
  .calc-body { padding: 0 24px 24px; }

  /* ── STEP INDICATOR ─────────────────────────────────────────────────────── */
  .step-indicator {
    display: flex; gap: 6px; padding: 0 24px 20px; align-items: center;
  }
  .step-dot {
    width: 8px; height: 8px; border-radius: 50%; background: var(--border); transition: all 0.3s;
  }
  .step-dot.active { background: var(--accent); width: 24px; border-radius: 4px; }
  .step-dot.complete { background: var(--green); }

  /* ── FORM ELEMENTS ──────────────────────────────────────────────────────── */
  .form-group { margin-bottom: 20px; }
  .form-label {
    font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-light); font-weight: 700; margin-bottom: 8px; display: block;
  }
  .form-row { display: flex; gap: 10px; }
  .form-row .form-group { flex: 1; }

  .input-field {
    width: 100%; padding: 14px 16px; border: 1.5px solid var(--border);
    border-radius: 10px; background: var(--bg); font-size: 16px; font-weight: 600;
    color: var(--text); transition: border-color 0.2s;
  }
  .input-field:focus { outline: none; border-color: var(--accent); }
  .input-field::placeholder { color: var(--border); font-weight: 400; }

  .input-with-unit {
    position: relative;
  }
  .input-with-unit input { padding-right: 50px; }
  .input-unit {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    font-size: 12px; color: var(--text-light); font-weight: 600;
  }

  /* ── TOGGLE PILLS ───────────────────────────────────────────────────────── */
  .toggle-group {
    display: flex; background: var(--cream); border-radius: 10px; padding: 3px; gap: 3px;
  }
  .toggle-pill {
    flex: 1; padding: 12px 8px; border: none; background: transparent;
    border-radius: 8px; font-size: 13px; font-weight: 600; color: var(--text-light);
    cursor: pointer; transition: all 0.2s; text-align: center;
  }
  .toggle-pill.active {
    background: var(--warm-white); color: var(--text);
    box-shadow: 0 1px 4px var(--shadow);
  }
  .toggle-pill:hover:not(.active) { color: var(--text); }

  /* ── UNIT TOGGLE ────────────────────────────────────────────────────────── */
  .unit-toggle {
    display: flex; background: var(--cream); border-radius: 8px; padding: 2px;
    width: fit-content; margin-bottom: 16px;
  }
  .unit-toggle-btn {
    padding: 6px 14px; border: none; background: transparent; border-radius: 6px;
    font-size: 11px; font-weight: 700; color: var(--text-light); cursor: pointer;
    transition: all 0.2s; letter-spacing: 0.5px; text-transform: uppercase;
  }
  .unit-toggle-btn.active {
    background: var(--warm-white); color: var(--text); box-shadow: 0 1px 3px var(--shadow);
  }

  /* ── ACTIVITY CARDS ─────────────────────────────────────────────────────── */
  .activity-options { display: flex; flex-direction: column; gap: 8px; }
  .activity-card {
    display: flex; align-items: center; gap: 14px; padding: 14px 16px;
    border: 1.5px solid var(--border); border-radius: 12px; cursor: pointer;
    transition: all 0.2s; background: var(--bg);
  }
  .activity-card:hover { border-color: var(--accent-light); }
  .activity-card.selected { border-color: var(--accent); background: #EAF1F8; }
  .activity-radio {
    width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--border);
    flex-shrink: 0; display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
  }
  .activity-card.selected .activity-radio {
    border-color: var(--accent);
  }
  .activity-card.selected .activity-radio::after {
    content: ''; width: 10px; height: 10px; border-radius: 50%; background: var(--accent);
  }
  .activity-name { font-size: 14px; font-weight: 600; color: var(--text); line-height: 1.3; }
  .activity-desc { font-size: 11px; color: var(--text-light); line-height: 1.4; margin-top: 1px; }

  /* ── GOAL CARDS ─────────────────────────────────────────────────────────── */
  .goal-options { display: flex; gap: 10px; }
  .goal-card {
    flex: 1; padding: 20px 12px; border: 1.5px solid var(--border); border-radius: 14px;
    cursor: pointer; transition: all 0.2s; background: var(--bg); text-align: center;
  }
  .goal-card:hover { border-color: var(--accent-light); }
  .goal-card.selected { border-color: var(--accent); background: #EAF1F8; }
  .goal-icon { font-size: 28px; margin-bottom: 8px; }
  .goal-name { font-size: 13px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
  .goal-cal { font-size: 11px; color: var(--text-light); }

  /* ── RESULT CARD ────────────────────────────────────────────────────────── */
  .result-section { animation: fadeSlideUp 0.4s ease; }
  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .tdee-result {
    text-align: center; padding: 28px 20px; background: linear-gradient(135deg, var(--cream) 0%, #f0e8dd 100%);
    border-radius: 14px; margin-bottom: 24px;
  }
  .tdee-label {
    font-size: 11px; text-transform: uppercase; letter-spacing: 2px;
    color: var(--text-light); font-weight: 700; margin-bottom: 4px;
  }
  .tdee-value {
    font-family: 'LT Serif', Georgia, serif; font-size: 48px; font-weight: 700; color: var(--text);
    line-height: 1.1;
  }
  .tdee-unit { font-size: 16px; color: var(--text-light); font-weight: 400; }
  .tdee-goal-label {
    font-size: 12px; color: var(--accent); font-weight: 600; margin-top: 6px;
    text-transform: uppercase; letter-spacing: 1px;
  }

  /* ── MACRO SPLIT ────────────────────────────────────────────────────────── */
  .macro-split-card {
    background: var(--warm-white); border: 1px solid var(--border);
    border-radius: 16px; margin: 20px 0; padding: 24px;
    box-shadow: 0 2px 12px var(--shadow);
  }
  .macro-split-header {
    display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;
  }
  .macro-split-header h2 {
    font-family: 'LT Serif', Georgia, serif; font-size: 18px; font-weight: 400;
  }

  .total-cal-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px; background: var(--cream); border-radius: 12px; margin-bottom: 20px;
  }
  .total-cal-row.over { background: var(--red-light); }
  .total-cal-left { display: flex; flex-direction: column; }
  .total-cal-label {
    font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-light); font-weight: 700;
  }
  .total-cal-value {
    font-family: 'LT Serif', Georgia, serif; font-size: 28px; font-weight: 700; color: var(--text);
  }
  .total-cal-row.over .total-cal-value { color: var(--red); }
  .total-pct-badge {
    font-size: 14px; font-weight: 700; padding: 6px 14px; border-radius: 20px;
    background: var(--green-light); color: var(--green);
  }
  .total-pct-badge.over { background: var(--red-light); color: var(--red); }

  .macro-row {
    display: flex; align-items: center; gap: 12px; padding: 16px 0;
    border-bottom: 1px solid var(--border);
  }
  .macro-row:last-child { border-bottom: none; }

  .macro-color-dot {
    width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0;
  }
  .dot-protein { background: var(--green); }
  .dot-carbs { background: #c9a85a; }
  .dot-fats { background: #8ca4c9; }

  .macro-info { flex: 1; min-width: 0; }
  .macro-name {
    font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-light); font-weight: 700;
  }
  .macro-kcal-note { font-size: 10px; color: var(--text-light); margin-top: 1px; }

  .macro-inputs-row { display: flex; align-items: center; gap: 8px; }

  .macro-pct-input, .macro-gram-input {
    width: 68px; padding: 10px 8px; border: 1.5px solid var(--border);
    border-radius: 8px; background: var(--bg); font-size: 15px; font-weight: 600;
    color: var(--text); text-align: center; transition: border-color 0.2s;
  }
  .macro-pct-input:focus, .macro-gram-input:focus { outline: none; border-color: var(--accent); }
  .macro-input-label { font-size: 10px; color: var(--text-light); font-weight: 600; }

  .macro-bar-track {
    height: 6px; background: var(--cream); border-radius: 3px; margin-top: 8px; overflow: hidden;
  }
  .macro-bar-fill {
    height: 100%; border-radius: 3px; transition: width 0.4s ease;
  }
  .bar-protein { background: var(--green); }
  .bar-carbs { background: #c9a85a; }
  .bar-fats { background: #8ca4c9; }

  /* ── VISUAL RING ────────────────────────────────────────────────────────── */
  .macro-ring-container {
    display: flex; justify-content: center; margin-bottom: 20px;
  }
  .macro-ring { position: relative; width: 160px; height: 160px; }
  .macro-ring svg { transform: rotate(-90deg); }
  .macro-ring-center {
    position: absolute; inset: 0; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
  }
  .ring-pct { font-family: 'LT Serif', Georgia, serif; font-size: 32px; font-weight: 700; color: var(--text); }
  .ring-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); }

  /* ── BUTTONS ────────────────────────────────────────────────────────────── */
  .btn-primary {
    width: 100%; padding: 16px; background: var(--text); color: white; border: none;
    border-radius: 12px; font-size: 15px; font-weight: 700; cursor: pointer;
    transition: background 0.2s; letter-spacing: 0.5px;
  }
  .btn-primary:hover { background: var(--accent); }
  .btn-primary:disabled { background: var(--border); cursor: not-allowed; }

  .btn-secondary {
    width: 100%; padding: 14px; background: transparent; color: var(--text);
    border: 1.5px solid var(--border); border-radius: 12px; font-size: 14px;
    font-weight: 600; cursor: pointer; transition: all 0.2s;
  }
  .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

  .btn-row { display: flex; gap: 10px; margin-top: 20px; }
  .btn-row .btn-secondary, .btn-row .btn-primary { flex: 1; width: auto; }

  /* ── STEP TRANSITIONS ───────────────────────────────────────────────────── */
  .calc-step { display: none; animation: fadeSlideUp 0.3s ease; }
  .calc-step.active { display: block; }

  /* ── SAVED STATE ────────────────────────────────────────────────────────── */
  .saved-banner {
    display: none; align-items: center; gap: 8px; padding: 12px 16px;
    background: var(--green-light); border-radius: 10px; margin-bottom: 16px;
    font-size: 13px; color: var(--green); font-weight: 600;
    animation: fadeSlideUp 0.3s ease;
  }
  .saved-banner.show { display: flex; }

  /* ── SETTINGS MODAL ─────────────────────────────────────────────────────── */
  .settings-modal-overlay {
    position: fixed; inset: 0; background: rgba(33,28,23,0.5); z-index: 400;
    display: none; align-items: flex-end; justify-content: center;
  }
  .settings-modal-overlay.show { display: flex; }
  .settings-modal {
    background: var(--warm-white); border-radius: 20px 20px 0 0; padding: 28px 24px 36px;
    width: 100%; max-width: 480px; max-height: 85vh; overflow-y: auto;
    animation: slideUp 0.3s ease; position: relative;
  }
  .settings-modal-close {
    position: absolute; top: 16px; right: 20px; background: none; border: none;
    font-size: 24px; color: var(--text-light); cursor: pointer;
  }
  .settings-modal h2 {
    font-family: 'LT Serif', Georgia, serif; font-size: 22px; font-weight: 400; margin-bottom: 20px; color: var(--text);
  }
  .settings-section {
    margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border);
  }
  .settings-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
  .settings-section-title {
    font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-light); font-weight: 700; margin-bottom: 12px;
  }
  .settings-login-form .form-group { margin-bottom: 16px; }
  .settings-profile-row { display: flex; gap: 10px; margin-bottom: 16px; }
  .settings-profile-row .form-group { flex: 1; }
  .settings-logged-in-as {
    font-size: 14px; color: var(--text-light); margin-bottom: 16px;
  }
  .settings-logged-in-as strong { color: var(--text); }
  .settings-logout-btn {
    padding: 12px 20px; background: transparent; color: var(--text-light);
    border: 1.5px solid var(--border); border-radius: 10px; font-size: 14px;
    font-weight: 600; cursor: pointer; transition: all 0.2s;
  }
  .settings-logout-btn:hover { border-color: var(--red); color: var(--red); }

  /* ── RESPONSIVE ─────────────────────────────────────────────────────────── */
  @media (max-width: 400px) {
    .goal-options { flex-direction: column; }
    .macro-inputs-row { gap: 6px; }
    .macro-pct-input, .macro-gram-input { width: 58px; padding: 8px 6px; font-size: 14px; }
  }
  /* ── GROCERY TAB ──────────────────────────────────────────────────────── */
  .grocery-cooking-for {
    display: flex; align-items: center; justify-content: space-between;
    background: var(--warm-white); border: 1px solid var(--border); border-radius: 14px;
    padding: 16px 18px; margin: 16px 0 12px;
  }
  .grocery-cooking-label {
    font-size: 14px; font-weight: 700; color: var(--text);
  }
  .grocery-cooking-adjuster { display: flex; align-items: center; gap: 14px; }
  .grocery-cooking-display {
    font-size: 14px; font-weight: 600; color: var(--text);
    background: var(--cream); padding: 6px 16px; border-radius: 20px; min-width: 90px;
    text-align: center;
  }

  .grocery-progress-row {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 6px; padding: 0 2px;
  }
  .grocery-progress-text { font-size: 12px; color: var(--text-light); }
  .grocery-progress-pct { font-size: 12px; font-weight: 700; color: var(--green); }
  .grocery-progress-track {
    height: 6px; background: var(--cream); border-radius: 3px; overflow: hidden;
    margin-bottom: 16px;
  }
  .grocery-progress-fill {
    height: 100%; background: var(--green); border-radius: 3px; transition: width 0.4s ease;
  }

  .grocery-list-content { margin-bottom: 16px; }

  .grocery-tab-category {
    background: var(--warm-white); border: 1px solid var(--border); border-radius: 14px;
    margin-bottom: 10px; overflow: hidden;
  }
  .grocery-tab-cat-header {
    padding: 12px 16px; font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; color: var(--accent); background: var(--cream);
    border-bottom: 1px solid var(--border); display: flex; align-items: center;
    justify-content: space-between;
  }
  .grocery-tab-cat-count {
    font-size: 10px; color: var(--text-light); font-weight: 600;
    background: var(--warm-white); padding: 2px 8px; border-radius: 10px;
  }
  .grocery-tab-cat-body { padding: 6px 12px; }

  .grocery-tab-item {
    display: flex; align-items: flex-start; gap: 10px; padding: 10px 4px;
    border-bottom: 1px solid var(--border); transition: opacity 0.2s;
  }
  .grocery-tab-item:last-child { border-bottom: none; }
  .grocery-tab-item.checked { opacity: 0.5; }
  .grocery-tab-item.checked .grocery-tab-item-text { text-decoration: line-through; }

  .grocery-tab-item input[type="checkbox"] {
    width: 18px; height: 18px; accent-color: var(--accent); flex-shrink: 0;
    margin-top: 1px; cursor: pointer;
  }
  .grocery-tab-item-text { font-size: 14px; color: var(--text); line-height: 1.4; cursor: pointer; }

  .grocery-tab-empty {
    text-align: center; padding: 40px 20px; color: var(--text-light); font-size: 14px;
  }
  .grocery-tab-empty-icon { font-size: 40px; margin-bottom: 12px; }
  .grocery-tab-empty-text { line-height: 1.6; }
  .grocery-tab-empty-btn {
    display: inline-block; margin-top: 12px; padding: 10px 20px; background: var(--text);
    color: #fff; border: none; border-radius: 10px; font-size: 13px; font-weight: 600;
    cursor: pointer;
  }

  .grocery-actions {
    display: flex; gap: 10px; margin-bottom: 10px;
  }

  .grocery-copy-btn {
    width: 100%; padding: 12px; background: none; border: 1px solid var(--border);
    border-radius: 10px; font-size: 13px; font-weight: 600; color: var(--text-light);
    cursor: pointer; transition: all 0.2s; margin-bottom: 24px;
  }
  .grocery-copy-btn:hover { border-color: var(--accent); color: var(--accent); }

  .grocery-include-schedule-label {
    display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
    font-size: 13px; color: var(--text); cursor: pointer; font-weight: 500;
  }
  .grocery-include-schedule-label input[type="checkbox"] {
    width: 18px; height: 18px; accent-color: var(--accent); flex-shrink: 0;
  }
  .grocery-print-schedule {
    display: none; margin-bottom: 0;
  }
  .grocery-print-schedule.has-content {
    display: block; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 2px solid var(--border);
  }
  .grocery-print-schedule h3 {
    font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--accent); margin-bottom: 12px;
  }
  .grocery-print-schedule-day {
    margin-bottom: 12px; font-size: 13px;
  }
  .grocery-print-schedule-day-name { font-weight: 700; color: var(--text); margin-bottom: 4px; }
  .grocery-print-schedule-meals { color: var(--text-light); padding-left: 12px; }

  @media print {
    body * { visibility: hidden; }
    #grocery-print-schedule.has-content, #grocery-print-schedule.has-content *,
    #grocery-tab-list, #grocery-tab-list * { visibility: visible; }
    #grocery-print-schedule.has-content { display: block !important; position: relative !important; margin-bottom: 16px !important; padding-bottom: 12px !important; border-bottom: 2px solid #ccc !important; }
    #grocery-tab-list { position: relative !important; left: 0 !important; top: 0 !important; width: 100%; }
    .bottom-nav, .app-header, .grocery-cooking-for, .grocery-progress-row,
    .grocery-progress-track, .grocery-actions, .grocery-copy-btn, .grocery-include-schedule-label { display: none !important; }
    .grocery-tab-item input[type="checkbox"] { -webkit-appearance: checkbox; appearance: checkbox; }
  }

  /* ── PLAN TAB ─────────────────────────────────────────────────────────── */
  .plan-day-selector {
    display: flex; gap: 4px; padding: 16px 0 12px; overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .plan-day-btn {
    flex-shrink: 0; padding: 10px 6px; min-width: 52px; border: 1.5px solid var(--border);
    background: var(--bg); border-radius: 10px; cursor: pointer; text-align: center;
    transition: all 0.2s;
  }
  .plan-day-btn.active { border-color: var(--accent); background: #EAF1F8; }
  .plan-day-btn.has-meals { border-color: var(--green-light); }
  .plan-day-btn.active.has-meals { border-color: var(--accent); }
  .plan-day-label { font-size: 10px; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; }
  .plan-day-btn.active .plan-day-label { color: var(--accent); }
  .plan-day-cal { font-size: 11px; color: var(--text-light); margin-top: 2px; }
  .plan-day-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--green); margin: 4px auto 0; display: none; }
  .plan-day-btn.has-meals .plan-day-dot { display: block; }

  .plan-macro-summary {
    background: var(--warm-white); border: 1px solid var(--border); border-radius: 14px;
    padding: 16px 18px; margin-bottom: 16px; display: flex; flex-direction: column; gap: 10px;
  }
  .plan-macro-top { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px; }
  .plan-macro-name { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); }
  .plan-macro-nums { font-size: 12px; color: var(--text); }
  .plan-macro-nums span:first-child { font-weight: 700; }
  .plan-macro-track { height: 6px; background: var(--cream); border-radius: 3px; overflow: hidden; }
  .plan-macro-fill { height: 100%; border-radius: 3px; transition: width 0.4s ease; max-width: 100%; }
  .plan-macro-fill.over { opacity: 0.8; }

  .plan-meals { display: flex; flex-direction: column; gap: 12px; margin-bottom: 16px; }

  .plan-meal-section {
    background: var(--warm-white); border: 1px solid var(--border); border-radius: 14px;
    overflow: hidden;
  }
  .plan-meal-header {
    padding: 12px 16px; font-size: 12px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; color: var(--text-light); border-bottom: 1px solid var(--border);
    background: var(--cream);
  }
  .plan-meal-body { padding: 8px 12px; min-height: 48px; }
  .plan-meal-empty {
    font-size: 12px; color: var(--border); text-align: center; padding: 12px 0; font-style: italic;
  }

  .plan-meal-chip {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 10px 12px; border-radius: 10px; margin-bottom: 6px; background: var(--bg);
    border: 1px solid var(--border); transition: all 0.2s;
  }
  .plan-meal-chip:last-child { margin-bottom: 4px; }
  .plan-chip-info { flex: 1; min-width: 0; }
  .plan-chip-title { font-size: 13px; font-weight: 600; color: var(--text); line-height: 1.3;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .plan-chip-macros { font-size: 10px; color: var(--text-light); margin-top: 2px; }
  .plan-chip-remove {
    background: none; border: none; color: var(--accent); cursor: pointer;
    font-size: 18px; padding: 0 4px; line-height: 1; flex-shrink: 0;
  }
  .plan-chip-remove:hover { color: var(--red); }

  .plan-add-meal-btn { margin-bottom: 16px; }

  .plan-week-toggle {
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 6px;
    padding: 12px; background: none; border: 1px solid var(--border); border-radius: 10px;
    font-size: 13px; font-weight: 600; color: var(--text-light); cursor: pointer;
    transition: all 0.2s; margin-bottom: 16px;
  }
  .plan-week-toggle:hover { border-color: var(--accent); color: var(--accent); }

  .plan-week-overview { margin-bottom: 24px; animation: fadeSlideUp 0.3s ease; }
  .plan-week-grid {
    display: flex; flex-direction: column; gap: 8px;
  }
  .plan-week-day-row {
    background: var(--warm-white); border: 1px solid var(--border); border-radius: 10px;
    padding: 12px 14px; cursor: pointer; transition: all 0.2s;
  }
  .plan-week-day-row:hover { border-color: var(--accent-light); }
  .plan-week-day-header {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;
  }
  .plan-week-day-name { font-size: 13px; font-weight: 700; color: var(--text); }
  .plan-week-day-cals { font-size: 12px; color: var(--text-light); }
  .plan-week-day-meals { font-size: 11px; color: var(--text-light); line-height: 1.5; }
  .plan-week-day-empty { font-size: 11px; color: var(--border); font-style: italic; }

  /* ── PLAN TAB RESPONSIVE ────────────────────────────────────────────── */
  @media (max-width: 360px) {
    .plan-day-btn { min-width: 44px; padding: 8px 4px; }
  }
  .recipes-search-bar {
    display: flex; gap: 8px; padding: 16px 0; position: sticky; top: 56px;
    background: var(--bg); z-index: 50; border-bottom: 1px solid var(--border);
    margin-bottom: 12px;
  }
  .recipes-search-input-wrap {
    flex: 1; display: flex; align-items: center; gap: 8px;
    background: var(--warm-white); border: 1.5px solid var(--border);
    border-radius: 10px; padding: 10px 14px;
  }
  .recipes-search-icon { font-size: 14px; color: var(--text-light); flex-shrink: 0; }
  .recipes-search-input-wrap input {
    border: none; background: transparent; outline: none; font-size: 14px;
    color: var(--text); width: 100%;
  }
  .recipes-filter-toggle {
    display: flex; align-items: center; gap: 6px; padding: 10px 14px;
    border: 1.5px solid var(--border); background: var(--warm-white);
    border-radius: 10px; font-size: 13px; font-weight: 600; color: var(--text-light);
    cursor: pointer; white-space: nowrap; flex-shrink: 0; transition: all 0.2s;
  }
  .recipes-filter-toggle:hover { border-color: var(--accent); color: var(--accent); }
  .filter-badge {
    background: var(--accent); color: #fff; border-radius: 10px;
    padding: 1px 7px; font-size: 10px; font-weight: 700;
  }

  .filter-panel {
    background: var(--warm-white); border: 1px solid var(--border);
    border-radius: 12px; padding: 16px; margin-bottom: 12px;
    animation: fadeSlideUp 0.2s ease;
  }
  .filter-section { margin-bottom: 14px; }
  .filter-section:last-of-type { margin-bottom: 10px; }
  .filter-section-label {
    font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-light); font-weight: 700; margin-bottom: 8px;
  }
  .filter-chips { display: flex; flex-wrap: wrap; gap: 6px; }
  .filter-chip {
    padding: 6px 12px; border: 1.5px solid var(--border); background: var(--bg);
    border-radius: 20px; font-size: 12px; font-weight: 600; color: var(--text-light);
    cursor: pointer; transition: all 0.2s; white-space: nowrap;
  }
  .filter-chip:hover, .filter-chip.active { border-color: var(--accent); color: var(--accent); background: #EAF1F8; }
  .clear-filters-btn {
    background: none; border: none; font-size: 12px; color: var(--text-light);
    cursor: pointer; text-decoration: underline; padding: 4px 0;
  }

  .view-toggle-row {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 12px; padding: 0 2px;
  }
  .view-toggle-row .recipes-count { margin-bottom: 0; }
  .view-toggle {
    display: flex; background: var(--cream); border-radius: 8px; padding: 2px; gap: 2px;
  }
  .view-toggle-btn {
    width: 32px; height: 32px; border: none; background: transparent; border-radius: 6px;
    font-size: 16px; color: var(--text-light); cursor: pointer; transition: all 0.2s;
    display: flex; align-items: center; justify-content: center;
  }
  .view-toggle-btn.active {
    background: var(--warm-white); color: var(--text); box-shadow: 0 1px 3px var(--shadow);
  }

  /* ── LIST VIEW ──────────────────────────────────────────────────────── */
  .recipes-grid-mobile.list-view {
    grid-template-columns: 1fr; gap: 8px;
  }
  .recipes-grid-mobile.list-view .r-card {
    display: flex; flex-direction: row; align-items: center;
  }
  .recipes-grid-mobile.list-view .r-card-img { display: none; }
  .recipes-grid-mobile.list-view .r-card-body {
    display: flex; align-items: center; gap: 12px; width: 100%; padding: 12px 14px;
  }
  .recipes-grid-mobile.list-view .r-card-info {
    flex: 1; min-width: 0;
  }
  .recipes-grid-mobile.list-view .r-card-title {
    margin-bottom: 2px; font-size: 14px;
  }
  .recipes-grid-mobile.list-view .r-card-macros {
    display: flex; gap: 10px; border-top: none; padding-top: 0; flex-shrink: 0;
  }
  .recipes-grid-mobile.list-view .r-card-macro { text-align: center; min-width: 36px; }

  .recipes-count {
    font-size: 12px; color: var(--text-light);
    padding: 0 2px;
  }

  .recipes-grid-mobile {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;
    padding-bottom: 20px;
  }

  .r-card {
    background: var(--card-bg); border: 1px solid var(--border); border-radius: 12px;
    overflow: hidden; cursor: pointer; transition: all 0.2s;
  }
  .r-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px var(--shadow); }
  .r-card-img {
    width: 100%; height: 120px; object-fit: cover; display: block; background: var(--cream);
  }
  .r-card-img-wrap {
    height: 120px; overflow: hidden; background: var(--cream); flex-shrink: 0;
  }
  .r-card-img-wrap .r-card-img { height: 100%; }
  .r-card-img-placeholder {
    width: 100%; height: 120px; min-height: 120px;
    background: linear-gradient(135deg, var(--cream), var(--accent-light));
    display: flex; align-items: center; justify-content: center; font-size: 28px;
  }
  .r-card-body { padding: 10px 12px 12px; }
  .r-card-cat {
    font-size: 9px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
    color: var(--accent); margin-bottom: 4px;
  }
  .r-card-title {
    font-family: 'LT Serif', Georgia, serif; font-size: 13px; font-weight: 400; color: var(--text);
    line-height: 1.3; margin-bottom: 8px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    line-clamp: 2;
  }
  .r-card-macros {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 2px;
    border-top: 1px solid var(--border); padding-top: 8px;
  }
  .r-card-macro { text-align: center; }
  .r-card-macro-val { font-size: 12px; font-weight: 700; color: var(--text); }
  .r-card-macro-label { font-size: 8px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; }

  /* ── RECIPE DETAIL ──────────────────────────────────────────────────── */
  .recipe-detail-view { animation: fadeSlideUp 0.3s ease; }
  .back-to-browse {
    display: flex; align-items: center; gap: 6px; background: none; border: none;
    color: var(--text-light); font-size: 13px; cursor: pointer; padding: 16px 0 12px;
    transition: color 0.2s;
  }
  .back-to-browse:hover { color: var(--accent); }

  #detail-image-wrap img {
    width: 100%; height: 200px; object-fit: cover; border-radius: 14px;
    display: block; margin-bottom: 20px;
  }
  #detail-image-wrap .detail-img-placeholder {
    width: 100%; height: 200px; border-radius: 14px; margin-bottom: 20px;
    background: linear-gradient(135deg, var(--cream), var(--accent-light));
    display: flex; align-items: center; justify-content: center; font-size: 48px;
  }
  .detail-category-badge {
    display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: 1px;
    text-transform: uppercase; color: var(--accent); background: #EAF1F8;
    padding: 3px 10px; border-radius: 10px; margin-bottom: 8px;
  }
  .detail-title {
    font-family: 'LT Serif', Georgia, serif; font-size: 24px; font-weight: 400; line-height: 1.3;
    margin-bottom: 8px;
  }
  .detail-desc {
    font-size: 13px; color: var(--text-light); line-height: 1.6; margin-bottom: 14px;
  }
  .detail-tags-wrap { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 16px; }
  .detail-tag {
    font-size: 10px; font-weight: 600; color: var(--accent-dark); background: #EAF1F8;
    border: 1px solid var(--accent-light); border-radius: 6px; padding: 3px 8px;
  }

  .detail-stats-row {
    display: flex; gap: 20px; margin-bottom: 16px; padding: 14px 0;
    border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
  }
  .detail-stat { text-align: center; flex: 1; }
  .detail-stat-val { font-size: 16px; font-weight: 700; color: var(--text); display: block; }
  .detail-stat-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); }

  .detail-macros-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
    background: var(--cream); border-radius: 12px; padding: 14px; margin-bottom: 16px;
  }
  .detail-macro { text-align: center; }
  .detail-macro-val { font-size: 18px; font-weight: 700; color: var(--text); display: block; }
  .detail-macro-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); }

  .serving-adjuster {
    display: flex; align-items: center; justify-content: center; gap: 16px;
    margin-bottom: 20px;
  }
  .serving-btn {
    width: 36px; height: 36px; border-radius: 50%; border: 1.5px solid var(--border);
    background: var(--warm-white); font-size: 18px; font-weight: 700; color: var(--text);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
  }
  .serving-btn:hover { border-color: var(--accent); color: var(--accent); }
  .serving-display {
    font-size: 14px; font-weight: 600; color: var(--text);
    background: var(--cream); padding: 8px 20px; border-radius: 20px;
  }

  .detail-section { margin-bottom: 20px; }
  .detail-section-title {
    font-family: 'LT Serif', Georgia, serif; font-size: 16px; font-weight: 400; margin-bottom: 12px;
  }
  .detail-ingredient {
    padding: 8px 0; border-bottom: 1px solid var(--border); font-size: 13px; color: var(--text);
  }
  .detail-ingredient:last-child { border-bottom: none; }
  .detail-step {
    display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border);
  }
  .detail-step:last-child { border-bottom: none; }
  .detail-step-num {
    width: 28px; height: 28px; border-radius: 50%; background: var(--accent);
    color: #fff; font-size: 12px; font-weight: 700; display: flex; align-items: center;
    justify-content: center; flex-shrink: 0;
  }
  .detail-step-text { font-size: 13px; color: var(--text); line-height: 1.6; }

  .detail-source-link {
    display: inline-block; font-size: 12px; color: var(--accent); text-decoration: none;
    margin-bottom: 16px;
  }
  .detail-source-link:hover { text-decoration: underline; }

  .detail-add-btn { margin-bottom: 24px; }

  /* ── ADD TO PLAN MODAL ──────────────────────────────────────────────── */
  .add-modal-overlay {
    position: fixed; inset: 0; background: rgba(33,28,23,0.5); z-index: 300;
    display: flex; align-items: flex-end; justify-content: center;
  }
  .add-modal {
    background: var(--warm-white); border-radius: 20px 20px 0 0; padding: 28px 24px 36px;
    width: 100%; max-width: 480px; animation: slideUp 0.3s ease;
    max-height: 80vh; overflow-y: auto;
  }
  @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
  .add-modal-close {
    position: absolute; top: 16px; right: 20px; background: none; border: none;
    font-size: 24px; color: var(--text-light); cursor: pointer;
  }
  .add-modal-title { font-family: 'LT Serif', Georgia, serif; font-size: 20px; font-weight: 400; margin-bottom: 4px; }
  .add-modal-recipe { font-size: 13px; color: var(--text-light); margin-bottom: 20px; }
  .add-modal-section { margin-bottom: 20px; }

  .modal-day-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
  .modal-day-btn {
    padding: 10px 4px; border: 1.5px solid var(--border); background: var(--bg);
    border-radius: 8px; font-size: 11px; font-weight: 700; color: var(--text-light);
    cursor: pointer; text-align: center; transition: all 0.2s;
  }
  .modal-day-btn.selected { border-color: var(--accent); background: #EAF1F8; color: var(--accent); }

  .modal-meal-types { display: flex; gap: 8px; flex-wrap: wrap; }
  .modal-meal-btn {
    padding: 10px 16px; border: 1.5px solid var(--border); background: var(--bg);
    border-radius: 8px; font-size: 12px; font-weight: 600; color: var(--text-light);
    cursor: pointer; transition: all 0.2s;
  }
  .modal-meal-btn.selected { border-color: var(--accent); background: var(--accent); color: #fff; }

  @media (max-width: 360px) {
    .recipes-grid-mobile { grid-template-columns: 1fr; }
    .modal-day-grid { grid-template-columns: repeat(3, 1fr); }
  }

  /* ── WEB APP (desktop / larger screens) ─────────────────────────────────── */
  @media (min-width: 768px) {
    body { font-size: 16px; padding-bottom: 88px; }
    /* Keep the “mobile app” look centered on desktop */
    .app-header {
      padding: 18px 28px;
      max-width: 560px;
      margin: 0 auto;
      border-left: 1px solid var(--border);
      border-right: 1px solid var(--border);
    }
    .logo { font-size: 20px; }
    .main-content { max-width: 560px; padding: 0 24px; }
    .bottom-nav {
      left: 50%;
      right: auto;
      transform: translateX(-50%);
      width: min(560px, calc(100% - 24px));
      border-left: 1px solid var(--border);
      border-right: 1px solid var(--border);
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
      padding: 12px 0 12px;
      padding-bottom: max(12px, env(safe-area-inset-bottom, 0));
    }
    .nav-tab { padding: 12px 8px 10px; font-size: 11px; }
    .nav-tab .nav-icon { font-size: 24px; }
    .calc-card, .macro-split-card { margin: 24px 0; border-radius: 18px; }
    .calc-header { padding: 28px 28px 0; }
    .calc-header h2 { font-size: 22px; }
    .calc-subtitle { padding: 8px 28px 24px; font-size: 14px; }
    .calc-body { padding: 0 28px 28px; }
    .step-indicator { padding: 0 28px 24px; }
    .step-dot { width: 10px; height: 10px; }
    .step-dot.active { width: 28px; }
    .form-group { margin-bottom: 24px; }
    .form-label { font-size: 12px; margin-bottom: 10px; }
    .input-field { padding: 16px 18px; font-size: 17px; border-radius: 12px; }
    .toggle-pill { padding: 14px 12px; font-size: 14px; }
    .activity-card { padding: 16px 18px; border-radius: 14px; }
    .activity-name { font-size: 15px; }
    .activity-desc { font-size: 12px; }
    .goal-card { padding: 24px 16px; border-radius: 16px; }
    .goal-icon { font-size: 32px; }
    .goal-name { font-size: 14px; }
    .goal-cal { font-size: 12px; }
    .tdee-result { padding: 32px 24px; border-radius: 16px; margin-bottom: 28px; }
    .tdee-value { font-size: 52px; }
    .tdee-unit { font-size: 18px; }
    .macro-split-header h2 { font-size: 20px; }
    .macro-split-card { padding: 28px; }
    .total-cal-value { font-size: 30px; }
    .macro-ring { width: 180px; height: 180px; }
    .ring-pct { font-size: 36px; }
    .btn-primary, .btn-secondary { padding: 18px; font-size: 16px; border-radius: 14px; }
  }
</style>

<!-- ── APP HEADER ────────────────────────────────────────────────────────── -->
<div class="app-header">
  <div class="logo lt-logo" title="Life Time" style="width:140px;height:26px;background-image:url('<?php echo $mmpt_assets_url; ?>lifetime-hwol-k.png');background-repeat:no-repeat;background-position:left center;background-size:contain;text-indent:-9999px;overflow:hidden;"></div>
  <div class="header-right">
    <button class="settings-btn" title="Settings" onclick="openSettings()">⚙️</button>
  </div>
</div>
<!-- ── MAIN CONTENT ──────────────────────────────────────────────────────── -->
<div class="main-content">

  <!-- SAVED BANNER -->
  <div class="saved-banner" id="saved-banner">✅ Macros saved to your profile!</div>

  <!-- ── TDEE CALCULATOR CARD ──────────────────────────────────────────── -->
  <div class="calc-card" id="calc-card">
    <div class="calc-header">
      <h2>📊 Macro Calculator</h2>
      <button class="skip-btn" onclick="skipCalculator()">Skip — I know my macros</button>
    </div>
    <div class="calc-subtitle">Answer a few questions and we'll calculate your daily calories and macros.</div>

    <!-- Step Indicator -->
    <div class="step-indicator" id="step-indicator">
      <div class="step-dot active" id="dot-0"></div>
      <div class="step-dot" id="dot-1"></div>
      <div class="step-dot" id="dot-2"></div>
      <div class="step-dot" id="dot-3"></div>
      <div class="step-dot" id="dot-4"></div>
    </div>

    <div class="calc-body">

      <!-- STEP 0: Sex -->
      <div class="calc-step active" id="step-0">
        <div class="form-group">
          <label class="form-label">Sex</label>
          <div class="toggle-group">
            <button class="toggle-pill" onclick="selectSex('female')">Female</button>
            <button class="toggle-pill" onclick="selectSex('male')">Male</button>
          </div>
        </div>
        <button class="btn-primary" id="next-0" disabled onclick="nextStep(1)">Next →</button>
      </div>

      <!-- STEP 1: Age, Height, Weight -->
      <div class="calc-step" id="step-1">
        <div class="unit-toggle">
          <button class="unit-toggle-btn active" id="unit-imperial" onclick="setUnits('imperial')">Imperial</button>
          <button class="unit-toggle-btn" id="unit-metric" onclick="setUnits('metric')">Metric</button>
        </div>

        <div class="form-group">
          <label class="form-label">Age</label>
          <div class="input-with-unit">
            <input type="number" class="input-field" id="input-age" placeholder="e.g. 28" min="15" max="100" oninput="checkStep1()">
            <span class="input-unit">yrs</span>
          </div>
        </div>

        <!-- Imperial height -->
        <div id="height-imperial">
          <div class="form-group">
            <label class="form-label">Height</label>
            <div class="form-row">
              <div class="form-group">
                <div class="input-with-unit">
                  <input type="number" class="input-field" id="input-feet" placeholder="5" min="3" max="8" oninput="checkStep1()">
                  <span class="input-unit">ft</span>
                </div>
              </div>
              <div class="form-group">
                <div class="input-with-unit">
                  <input type="number" class="input-field" id="input-inches" placeholder="6" min="0" max="11" oninput="checkStep1()">
                  <span class="input-unit">in</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Metric height -->
        <div id="height-metric" style="display:none;">
          <div class="form-group">
            <label class="form-label">Height</label>
            <div class="input-with-unit">
              <input type="number" class="input-field" id="input-cm" placeholder="168" min="100" max="250" oninput="checkStep1()">
              <span class="input-unit">cm</span>
            </div>
          </div>
        </div>

        <!-- Weight -->
        <div class="form-group">
          <label class="form-label">Weight</label>
          <div class="input-with-unit">
            <input type="number" class="input-field" id="input-weight" placeholder="" min="50" max="500" oninput="checkStep1()">
            <span class="input-unit" id="weight-unit">lbs</span>
          </div>
        </div>

        <div class="btn-row">
          <button class="btn-secondary" onclick="prevStep(0)">← Back</button>
          <button class="btn-primary" id="next-1" disabled onclick="nextStep(2)">Next →</button>
        </div>
      </div>

      <!-- STEP 2: Activity Level -->
      <div class="calc-step" id="step-2">
        <div class="form-group">
          <label class="form-label">Activity Level</label>
          <div class="activity-options">
            <div class="activity-card" onclick="selectActivity(1.2, this)">
              <div class="activity-radio"></div>
              <div>
                <div class="activity-name">Sedentary</div>
                <div class="activity-desc">Little or no exercise</div>
              </div>
            </div>
            <div class="activity-card" onclick="selectActivity(1.375, this)">
              <div class="activity-radio"></div>
              <div>
                <div class="activity-name">Lightly Active</div>
                <div class="activity-desc">Light exercise 1–3 days/week</div>
              </div>
            </div>
            <div class="activity-card" onclick="selectActivity(1.55, this)">
              <div class="activity-radio"></div>
              <div>
                <div class="activity-name">Moderately Active</div>
                <div class="activity-desc">Light to moderate exercise 4–5 days/week</div>
              </div>
            </div>
            <div class="activity-card" onclick="selectActivity(1.725, this)">
              <div class="activity-radio"></div>
              <div>
                <div class="activity-name">Active</div>
                <div class="activity-desc">Moderate exercise 6–7 days/week or intense 3–4 times/week</div>
              </div>
            </div>
            <div class="activity-card" onclick="selectActivity(1.9, this)">
              <div class="activity-radio"></div>
              <div>
                <div class="activity-name">Very Active</div>
                <div class="activity-desc">Intense exercise 6–7 times/week, sports training, or physical job</div>
              </div>
            </div>
          </div>
        </div>
        <div class="btn-row">
          <button class="btn-secondary" onclick="prevStep(1)">← Back</button>
          <button class="btn-primary" id="next-2" disabled onclick="nextStep(3)">Next →</button>
        </div>
      </div>

      <!-- STEP 3: Goal -->
      <div class="calc-step" id="step-3">
        <div class="form-group">
          <label class="form-label">Your Goal</label>
          <div class="goal-options" id="goal-options">
            <div class="goal-card" onclick="selectGoal(-500, this)">
              <div class="goal-icon">🔥</div>
              <div class="goal-name">Lose</div>
              <div class="goal-cal" id="goal-lose-cal">−500 kcal</div>
            </div>
            <div class="goal-card" onclick="selectGoal(0, this)">
              <div class="goal-icon">⚖️</div>
              <div class="goal-name">Maintain</div>
              <div class="goal-cal" id="goal-maintain-cal">TDEE</div>
            </div>
            <div class="goal-card" onclick="selectGoal(500, this)">
              <div class="goal-icon">💪</div>
              <div class="goal-name">Gain</div>
              <div class="goal-cal" id="goal-gain-cal">+500 kcal</div>
            </div>
          </div>
        </div>
        <div class="btn-row">
          <button class="btn-secondary" onclick="prevStep(2)">← Back</button>
          <button class="btn-primary" id="next-3" disabled onclick="showResults()">See My TDEE →</button>
        </div>
      </div>

      <!-- STEP 4: Results -->
      <div class="calc-step" id="step-4">
        <div class="result-section">
          <div class="tdee-result">
            <div class="tdee-label">Your Daily Target</div>
            <div class="tdee-value" id="result-tdee">—</div>
            <div class="tdee-unit">kcal / day</div>
            <div class="tdee-goal-label" id="result-goal-label"></div>
          </div>
          <button class="btn-primary" onclick="acceptResults()">Use This TDEE ✓</button>
          <button class="btn-secondary" style="margin-top:10px;" onclick="prevStep(2)">← Recalculate</button>
        </div>
      </div>

    </div>
  </div>

  <!-- ── MACRO SPLIT CARD ──────────────────────────────────────────────── -->
  <div class="macro-split-card" id="macro-split-card" style="display:none;">
    <div class="macro-split-header">
      <h2>🎯 Your Daily Macros</h2>
    </div>

    <!-- Donut Ring -->
    <div class="macro-ring-container">
      <div class="macro-ring">
        <svg width="160" height="160" viewBox="0 0 160 160">
          <circle cx="80" cy="80" r="65" fill="none" stroke="var(--cream)" stroke-width="14"/>
          <circle id="ring-protein" cx="80" cy="80" r="65" fill="none" stroke="var(--green)" stroke-width="14" stroke-dasharray="0 408.4" stroke-linecap="round"/>
          <circle id="ring-carbs" cx="80" cy="80" r="65" fill="none" stroke="#c9a85a" stroke-width="14" stroke-dasharray="0 408.4" stroke-linecap="round"/>
          <circle id="ring-fats" cx="80" cy="80" r="65" fill="none" stroke="#8ca4c9" stroke-width="14" stroke-dasharray="0 408.4" stroke-linecap="round"/>
        </svg>
        <div class="macro-ring-center">
          <div class="ring-pct" id="ring-pct">100%</div>
          <div class="ring-label">of TDEE</div>
        </div>
      </div>
    </div>

    <!-- Total Calories -->
    <div class="total-cal-row" id="total-cal-row">
      <div class="total-cal-left">
        <span class="total-cal-label">Total Daily Calories</span>
        <span class="total-cal-value" id="total-cal-display">—</span>
      </div>
      <div class="total-pct-badge" id="total-pct-badge">100%</div>
    </div>

    <!-- Macro Rows -->
    <div id="macro-rows">
      <!-- Protein -->
      <div class="macro-row">
        <div class="macro-color-dot dot-protein"></div>
        <div class="macro-info">
          <div class="macro-name">Protein</div>
          <div class="macro-kcal-note"><span id="protein-kcal">0</span> kcal (4 kcal/g)</div>
          <div class="macro-bar-track"><div class="macro-bar-fill bar-protein" id="bar-protein" style="width:23%"></div></div>
        </div>
        <div class="macro-inputs-row">
          <div style="text-align:center;">
            <input type="number" class="macro-pct-input" id="pct-protein" value="23" min="0" max="100" oninput="onPctChange('protein')">
            <div class="macro-input-label">%</div>
          </div>
          <div style="text-align:center;">
            <input type="number" class="macro-gram-input" id="gram-protein" value="0" min="0" oninput="onGramChange('protein')">
            <div class="macro-input-label">grams</div>
          </div>
        </div>
      </div>

      <!-- Carbs -->
      <div class="macro-row">
        <div class="macro-color-dot dot-carbs"></div>
        <div class="macro-info">
          <div class="macro-name">Carbs</div>
          <div class="macro-kcal-note"><span id="carbs-kcal">0</span> kcal (4 kcal/g)</div>
          <div class="macro-bar-track"><div class="macro-bar-fill bar-carbs" id="bar-carbs" style="width:50%"></div></div>
        </div>
        <div class="macro-inputs-row">
          <div style="text-align:center;">
            <input type="number" class="macro-pct-input" id="pct-carbs" value="50" min="0" max="100" oninput="onPctChange('carbs')">
            <div class="macro-input-label">%</div>
          </div>
          <div style="text-align:center;">
            <input type="number" class="macro-gram-input" id="gram-carbs" value="0" min="0" oninput="onGramChange('carbs')">
            <div class="macro-input-label">grams</div>
          </div>
        </div>
      </div>

      <!-- Fats -->
      <div class="macro-row">
        <div class="macro-color-dot dot-fats"></div>
        <div class="macro-info">
          <div class="macro-name">Fats</div>
          <div class="macro-kcal-note"><span id="fats-kcal">0</span> kcal (9 kcal/g)</div>
          <div class="macro-bar-track"><div class="macro-bar-fill bar-fats" id="bar-fats" style="width:27%"></div></div>
        </div>
        <div class="macro-inputs-row">
          <div style="text-align:center;">
            <input type="number" class="macro-pct-input" id="pct-fats" value="27" min="0" max="100" oninput="onPctChange('fats')">
            <div class="macro-input-label">%</div>
          </div>
          <div style="text-align:center;">
            <input type="number" class="macro-gram-input" id="gram-fats" value="0" min="0" oninput="onGramChange('fats')">
            <div class="macro-input-label">grams</div>
          </div>
        </div>
      </div>
    </div>

    <div style="margin-top:24px;">
      <button class="btn-primary" onclick="saveMacros()">Save Macros ✓</button>
      <button class="btn-secondary" style="margin-top:10px;" onclick="showCalculator()">↻ Recalculate TDEE</button>
    </div>
  </div>

  <!-- ── RECIPES TAB ────────────────────────────────────────────────────── -->
  <div class="tab-page" id="page-recipes" style="display:none;">

    <!-- Search + Filter Bar -->
    <div class="recipes-search-bar">
      <div class="recipes-search-input-wrap">
        <span class="recipes-search-icon">🔍</span>
        <input type="text" id="recipe-search" placeholder="Search recipes..." oninput="filterRecipes()">
      </div>
      <button class="recipes-filter-toggle" id="filter-toggle-btn" onclick="toggleFilters()">
        ⚙️ <span class="filter-label-text">Filters</span>
        <span class="filter-badge" id="filter-badge" style="display:none;"></span>
      </button>
    </div>

    <!-- Filter Panel (collapsible) -->
    <div class="filter-panel" id="filter-panel" style="display:none;">
      <div class="filter-section">
        <div class="filter-section-label">Category</div>
        <div class="filter-chips" id="filter-category"></div>
      </div>
      <div class="filter-section">
        <div class="filter-section-label">Diet</div>
        <div class="filter-chips" id="filter-diet"></div>
      </div>
      <div class="filter-section">
        <div class="filter-section-label">Time</div>
        <div class="filter-chips" id="filter-time"></div>
      </div>
      <button class="clear-filters-btn" onclick="clearAllFilters()">Clear All Filters</button>
    </div>

    <!-- View Toggle -->
    <div class="view-toggle-row">
      <div class="recipes-count" id="recipes-count">0 recipes</div>
      <div class="view-toggle">
        <button class="view-toggle-btn active" id="view-grid-btn" onclick="setRecipeView('grid')" title="Grid view">▦</button>
        <button class="view-toggle-btn" id="view-list-btn" onclick="setRecipeView('list')" title="List view">☰</button>
      </div>
    </div>

    <!-- Recipe Grid -->
    <div class="recipes-grid-mobile" id="recipes-grid"></div>

    <!-- Recipe Detail View (hidden by default) -->
    <div class="recipe-detail-view" id="recipe-detail" style="display:none;">
      <button class="back-to-browse" onclick="closeRecipeDetail()">← Back to Recipes</button>

      <div id="detail-image-wrap"></div>
      <div class="detail-body">
        <div class="detail-category-badge" id="detail-category"></div>
        <h2 class="detail-title" id="detail-title"></h2>
        <p class="detail-desc" id="detail-desc"></p>

        <div class="detail-tags-wrap" id="detail-tags"></div>

        <div class="detail-stats-row">
          <div class="detail-stat"><span class="detail-stat-val" id="detail-prep"></span><span class="detail-stat-label">Prep</span></div>
          <div class="detail-stat"><span class="detail-stat-val" id="detail-cook"></span><span class="detail-stat-label">Cook</span></div>
          <div class="detail-stat"><span class="detail-stat-val" id="detail-servings"></span><span class="detail-stat-label">Servings</span></div>
        </div>

        <div class="detail-macros-grid">
          <div class="detail-macro"><span class="detail-macro-val" id="detail-cal"></span><span class="detail-macro-label">Calories</span></div>
          <div class="detail-macro"><span class="detail-macro-val" id="detail-protein"></span><span class="detail-macro-label">Protein</span></div>
          <div class="detail-macro"><span class="detail-macro-val" id="detail-carbs"></span><span class="detail-macro-label">Carbs</span></div>
          <div class="detail-macro"><span class="detail-macro-val" id="detail-fats"></span><span class="detail-macro-label">Fats</span></div>
        </div>

        <!-- Serving Adjuster -->
        <div class="serving-adjuster">
          <button class="serving-btn" onclick="adjustDetailServings(-1)">−</button>
          <span class="serving-display" id="detail-serving-display">1 serving</span>
          <button class="serving-btn" onclick="adjustDetailServings(1)">+</button>
        </div>

        <!-- Ingredients -->
        <div class="detail-section">
          <h3 class="detail-section-title">Ingredients</h3>
          <div id="detail-ingredients"></div>
        </div>

        <!-- Instructions -->
        <div class="detail-section">
          <h3 class="detail-section-title">Instructions</h3>
          <div id="detail-instructions"></div>
        </div>

        <!-- Source Link -->
        <a class="detail-source-link" id="detail-source" href="#" target="_blank">View Original Recipe ↗</a>

        <!-- Add to Plan Button -->
        <button class="btn-primary detail-add-btn" onclick="openAddModal()">+ Add to Plan</button>
      </div>
    </div>

    <!-- Add to Plan Modal -->
    <div class="add-modal-overlay" id="add-modal" style="display:none;" onclick="if(event.target===this)closeAddModal()">
      <div class="add-modal">
        <button class="add-modal-close" onclick="closeAddModal()">×</button>
        <h3 class="add-modal-title">Add to Plan</h3>
        <p class="add-modal-recipe" id="modal-recipe-name"></p>

        <div class="add-modal-section">
          <div class="filter-section-label">Select Days</div>
          <div class="modal-day-grid" id="modal-days"></div>
        </div>

        <div class="add-modal-section">
          <div class="filter-section-label">Meal Type</div>
          <div class="modal-meal-types" id="modal-meals"></div>
        </div>

        <button class="btn-primary" id="modal-confirm-btn" onclick="confirmAddToPlan()" disabled>Add to Plan ✓</button>
      </div>
    </div>

  </div>

  <!-- ── PLAN TAB ──────────────────────────────────────────────────────── -->
  <div class="tab-page" id="page-plan" style="display:none;">

    <!-- Day Selector -->
    <div class="plan-day-selector" id="plan-day-selector"></div>

    <!-- Daily Macro Progress -->
    <div class="plan-macro-summary" id="plan-macro-summary">
      <div class="plan-macro-item">
        <div class="plan-macro-top">
          <span class="plan-macro-name">Calories</span>
          <span class="plan-macro-nums"><span id="plan-cal-current">0</span> / <span id="plan-cal-goal">—</span></span>
        </div>
        <div class="plan-macro-track"><div class="plan-macro-fill fill-calories" id="plan-cal-bar" style="width:0%"></div></div>
      </div>
      <div class="plan-macro-item">
        <div class="plan-macro-top">
          <span class="plan-macro-name">Protein</span>
          <span class="plan-macro-nums"><span id="plan-pro-current">0</span>g / <span id="plan-pro-goal">—</span>g</span>
        </div>
        <div class="plan-macro-track"><div class="plan-macro-fill fill-protein" id="plan-pro-bar" style="width:0%"></div></div>
      </div>
      <div class="plan-macro-item">
        <div class="plan-macro-top">
          <span class="plan-macro-name">Carbs</span>
          <span class="plan-macro-nums"><span id="plan-carb-current">0</span>g / <span id="plan-carb-goal">—</span>g</span>
        </div>
        <div class="plan-macro-track"><div class="plan-macro-fill fill-carbs" id="plan-carb-bar" style="width:0%"></div></div>
      </div>
      <div class="plan-macro-item">
        <div class="plan-macro-top">
          <span class="plan-macro-name">Fats</span>
          <span class="plan-macro-nums"><span id="plan-fat-current">0</span>g / <span id="plan-fat-goal">—</span>g</span>
        </div>
        <div class="plan-macro-track"><div class="plan-macro-fill fill-fats" id="plan-fat-bar" style="width:0%"></div></div>
      </div>
    </div>

    <!-- Meal Slots -->
    <div class="plan-meals" id="plan-meals"></div>

    <!-- Add Meal Button -->
    <button class="btn-secondary plan-add-meal-btn" onclick="goToRecipesFromPlan()">+ Browse Recipes to Add</button>

    <!-- Weekly Overview Toggle -->
    <button class="plan-week-toggle" onclick="toggleWeekOverview()">
      <span id="week-toggle-text">Show Full Week Overview</span>
      <span id="week-toggle-arrow">↓</span>
    </button>

    <!-- Weekly Overview Grid -->
    <div class="plan-week-overview" id="plan-week-overview" style="display:none;">
      <div class="plan-week-grid" id="plan-week-grid"></div>
    </div>

  </div>

  <!-- ── GROCERY TAB ───────────────────────────────────────────────────── -->
  <div class="tab-page" id="page-grocery" style="display:none;">

    <!-- Cooking For -->
    <div class="grocery-cooking-for">
      <div class="grocery-cooking-label">Cooking For</div>
      <div class="grocery-cooking-adjuster">
        <button class="serving-btn" onclick="adjustCookingFor(-1)">−</button>
        <span class="grocery-cooking-display" id="grocery-cooking-display">1 person</span>
        <button class="serving-btn" onclick="adjustCookingFor(1)">+</button>
      </div>
    </div>

    <!-- Grocery Progress -->
    <div class="grocery-progress-row" id="grocery-progress-row">
      <span class="grocery-progress-text" id="grocery-progress-text">0 of 0 items</span>
      <span class="grocery-progress-pct" id="grocery-progress-pct">0%</span>
    </div>
    <div class="grocery-progress-track">
      <div class="grocery-progress-fill" id="grocery-progress-bar" style="width:0%"></div>
    </div>

    <!-- Option to include schedule with print/copy -->
    <label class="grocery-include-schedule-label">
      <input type="checkbox" id="grocery-include-schedule">
      Include planned meals when printing
    </label>

    <!-- Scheduled meals (populated when printing with option; hidden otherwise) -->
    <div id="grocery-print-schedule" class="grocery-print-schedule"></div>

    <!-- Grocery List -->
    <div class="grocery-list-content" id="grocery-tab-list"></div>

    <!-- Actions -->
    <div class="grocery-actions">
      <button class="btn-secondary" onclick="uncheckAllGroceries()">Uncheck All</button>
      <button class="btn-primary" onclick="printGroceryList()" style="flex:1;">🖨️ Print List</button>
    </div>

    <!-- Share / Copy -->
    <button class="grocery-copy-btn" onclick="copyGroceryList()">📋 Copy List to Clipboard</button>

  </div>

</div>

<!-- ── BOTTOM NAV ──────────────────────────────────────────────────────── -->
<div class="bottom-nav">
  <button class="nav-tab active" onclick="switchTab('macros', this)">
    <span class="nav-icon">📊</span>
    <span class="nav-label">Macros</span>
  </button>
  <button class="nav-tab" onclick="switchTab('recipes', this)">
    <span class="nav-icon">🍽️</span>
    <span class="nav-label">Recipes</span>
  </button>
  <button class="nav-tab" onclick="switchTab('plan', this)">
    <span class="nav-icon">📅</span>
    <span class="nav-label">Plan</span>
  </button>
  <button class="nav-tab" onclick="switchTab('grocery', this)">
    <span class="nav-icon">🛒</span>
    <span class="nav-label">Grocery</span>
  </button>
</div>

<!-- ── SETTINGS MODAL ─────────────────────────────────────────────────────── -->
<div class="settings-modal-overlay" id="settings-modal" onclick="if(event.target===this)closeSettings()">
  <div class="settings-modal">
    <button class="settings-modal-close" onclick="closeSettings()">×</button>
    <h2>Settings</h2>

    <!-- Login (when not logged in) -->
    <div class="settings-section" id="settings-login-section">
      <div class="settings-section-title">Account</div>
      <p style="font-size:14px;color:var(--text-light);margin-bottom:16px;line-height:1.5;">
        Log in to save your macros and meal plan across all your devices.
      </p>
      <a id="settings-login-link" href="/wp-login.php" style="display:inline-block;padding:14px 24px;background:var(--text);color:white;border-radius:12px;font-size:15px;font-weight:700;text-decoration:none;">Log in / Sign up</a>
    </div>

    <!-- Logged in: Profile + Logout -->
    <div class="settings-section" id="settings-profile-section" style="display:none;">
      <div class="settings-section-title">Account</div>
      <p class="settings-logged-in-as">Logged in as <strong id="settings-user-name">—</strong></p>
      <button class="settings-logout-btn" onclick="doLogout()">Log out</button>
    </div>

    <!-- Profile: Calories & Macros (when logged in) -->
    <div class="settings-section" id="settings-macros-section" style="display:none;">
      <div class="settings-section-title">Profile — Calories &amp; Macros</div>
      <p style="font-size:13px;color:var(--text-light);margin-bottom:16px;">Change your daily targets here. They'll be used across the app and on your plan.</p>
      <div class="form-group">
        <label class="form-label">Daily calories (kcal)</label>
        <input type="number" class="input-field" id="settings-profile-cal" min="0" placeholder="e.g. 2000">
      </div>
      <div class="settings-profile-row">
        <div class="form-group">
          <label class="form-label">Protein (g)</label>
          <input type="number" class="input-field" id="settings-profile-protein" min="0" placeholder="0">
        </div>
        <div class="form-group">
          <label class="form-label">Carbs (g)</label>
          <input type="number" class="input-field" id="settings-profile-carbs" min="0" placeholder="0">
        </div>
        <div class="form-group">
          <label class="form-label">Fats (g)</label>
          <input type="number" class="input-field" id="settings-profile-fats" min="0" placeholder="0">
        </div>
      </div>
      <button class="btn-primary" onclick="saveProfileFromSettings()">Save to profile</button>
    </div>

  </div>
</div>


<div id="login-overlay" style="display:none;position:fixed;inset:0;background:rgba(33,28,23,0.85);z-index:500;align-items:center;justify-content:center;overflow-y:auto;padding:20px;">
  <div style="background:white;border-radius:20px;padding:32px;max-width:360px;width:100%;">
    <div style="text-align:center;margin-bottom:24px;">
      <img src="<?php echo $mmpt_assets_url; ?>lifetime-hwol-k.png" alt="Life Time" style="height:34px;width:auto;margin:0 auto 14px;display:block;">
    </div>

    <div id="auth-error" style="display:none;background:var(--red-light);color:var(--red);padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:16px;line-height:1.4;"></div>
    <div id="auth-success" style="display:none;background:#f0faf0;color:#2d6a2d;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:16px;line-height:1.4;"></div>

    <!-- LOGIN -->
    <div id="auth-screen-login">
      <p style="color:var(--text-light);font-size:14px;text-align:center;margin-bottom:20px;">Log in to save your macros and meal plan across all your devices.</p>
      <input type="email" id="auth-login-email" placeholder="Email address" autocomplete="email" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <input type="password" id="auth-login-password" placeholder="Password" autocomplete="current-password" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <div id="auth-turnstile-login" style="margin-bottom:12px;"></div>
      <button onclick="doAuthLogin()" id="auth-login-btn" style="display:block;width:100%;padding:16px;background:var(--text);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">Log in</button>
      <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--text-light);">
        <a href="#" onclick="showAuthScreen('forgot');return false;" style="color:var(--accent);">Forgot password?</a>
      </p>
      <p style="text-align:center;margin-top:8px;font-size:13px;color:var(--text-light);">
        Don't have an account? <a href="#" onclick="showAuthScreen('register');return false;" style="color:var(--accent);font-weight:600;">Sign up</a>
      </p>
    </div>

    <!-- REGISTER -->
    <div id="auth-screen-register" style="display:none;">
      <p style="color:var(--text-light);font-size:14px;text-align:center;margin-bottom:20px;">Create your account to save your macros and meal plan.</p>
      <input type="email" id="auth-reg-email" placeholder="Email address" autocomplete="email" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <input type="password" id="auth-reg-password" placeholder="Password (min. 8 characters)" autocomplete="new-password" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <div id="auth-turnstile-register" style="margin-bottom:12px;"></div>
      <button onclick="doAuthRegister()" id="auth-reg-btn" style="display:block;width:100%;padding:16px;background:var(--accent);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">Create account</button>
      <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--text-light);">
        Already have an account? <a href="#" onclick="showAuthScreen('login');return false;" style="color:var(--accent);font-weight:600;">Log in</a>
      </p>
    </div>

    <!-- FORGOT PASSWORD -->
    <div id="auth-screen-forgot" style="display:none;">
      <p style="color:var(--text-light);font-size:14px;text-align:center;margin-bottom:20px;">Enter your email and we'll send you a reset link.</p>
      <input type="email" id="auth-forgot-email" placeholder="Email address" autocomplete="email" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <div id="auth-turnstile-forgot" style="margin-bottom:12px;"></div>
      <button onclick="doAuthForgot()" id="auth-forgot-btn" style="display:block;width:100%;padding:16px;background:var(--text);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">Send reset link</button>
      <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--text-light);">
        <a href="#" onclick="showAuthScreen('login');return false;" style="color:var(--accent);">Back to log in</a>
      </p>
    </div>

    <!-- RESET PASSWORD (reached via emailed link) -->
    <div id="auth-screen-reset" style="display:none;">
      <p style="color:var(--text-light);font-size:14px;text-align:center;margin-bottom:20px;">Choose a new password for your account.</p>
      <input type="hidden" id="auth-reset-key">
      <input type="hidden" id="auth-reset-login">
      <input type="password" id="auth-new-password" placeholder="New password (min. 8 characters)" autocomplete="new-password" style="display:block;width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;font-family:inherit;margin-bottom:12px;outline:none;color:var(--text);">
      <button onclick="doAuthReset()" id="auth-reset-btn" style="display:block;width:100%;padding:16px;background:var(--text);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">Set new password</button>
    </div>
  </div>
</div>
