{{--
    resources/views/components/dashboard/styles.blade.php
    Shared CSS untuk semua halaman Dashboard
--}}
<style>
/* ─── Page Header ───────────────────────────── */
.dash-pg-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 26px 28px 0;
    gap: 12px;
}
.dash-pg-title    { font-size: 21px; font-weight: 600; letter-spacing: -.3px; color: var(--text-1); }
.dash-pg-subtitle { font-size: 12.5px; color: var(--text-3); margin-top: 3px; }

/* ─── Toolbar ───────────────────────────────── */
.dash-toolbar { display: flex; align-items: center; gap: 9px; }

.dash-select {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 7px 30px 7px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-1);
    cursor: pointer; outline: none; appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
}

.dash-btn-export {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px; padding: 7px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-2);
    cursor: pointer; text-decoration: none;
    transition: border-color .15s, color .12s;
}
.dash-btn-export:hover { border-color: var(--text-2); color: var(--text-1); }
.dash-btn-export svg { width: 14px; height: 14px; }

/* ─── Body ──────────────────────────────────── */
.dash-pg-body { padding: 20px 28px 32px; }

/* ─── Stat Cards ─────────────────────────────── */
.dash-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px; margin-bottom: 18px;
}

.dash-stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 16px 18px;
}
.dash-stat-top {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.dash-stat-label { font-size: 12px; color: var(--text-3); font-weight: 400; }
.dash-stat-icon  {
    width: 28px; height: 28px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
}
.dash-stat-icon svg { width: 14px; height: 14px; }
.si-blue   { background: #EFF6FF; color: #3B82F6; }
.si-teal   { background: #CCFBF1; color: #0D9488; }
.si-red    { background: #FEE2E2; color: #EF4444; }
.si-amber  { background: #FEF3C7; color: #D97706; }

.dash-stat-num  { font-size: 28px; font-weight: 700; color: var(--text-1); line-height: 1; }

/* ─── Two-col grid ───────────────────────────── */
.dash-two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
}

.dash-full-col { margin-bottom: 14px; }

/* ─── Panel ──────────────────────────────────── */
.dash-panel {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 18px 18px 14px;
}

.dash-panel-head {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}
.dash-panel-title {
    font-size: 14px; font-weight: 600; color: var(--text-1);
}
.dash-panel-action {
    background: none; border: none; cursor: pointer;
    color: var(--text-3); line-height: 0; padding: 2px;
    border-radius: 4px; transition: color .12s;
}
.dash-panel-action:hover { color: var(--text-1); }
.dash-panel-action svg { width: 16px; height: 16px; }

/* ─── Donut Chart ────────────────────────────── */
.donut-wrap {
    display: flex; flex-direction: column; align-items: center;
    padding: 8px 0 4px;
}
.donut-svg-wrap {
    position: relative; width: 160px; height: 160px;
    margin-bottom: 16px;
}
.donut-svg { width: 160px; height: 160px; transform: rotate(-90deg); }
.donut-legend {
    display: flex; flex-wrap: wrap;
    justify-content: center; gap: 6px 14px;
}
.donut-legend-item {
    display: flex; align-items: center; gap: 5px;
    font-size: 12px; color: var(--text-2);
}
.donut-dot {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
}

/* ─── Activity List ──────────────────────────── */
.activity-list {
    max-height: 230px; overflow-y: auto;
}
.activity-list::-webkit-scrollbar { width: 4px; }
.activity-list::-webkit-scrollbar-track { background: transparent; }
.activity-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

.activity-item {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 7px 0;
    border-bottom: 1px solid #F9FAFB;
}
.activity-item:last-child { border-bottom: none; }

.activity-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 700; color: #fff;
    flex-shrink: 0; text-transform: uppercase;
}
.av-c1 { background: #3B82F6; }
.av-c2 { background: #8B5CF6; }
.av-c3 { background: #10B981; }
.av-c4 { background: #F59E0B; }
.av-c5 { background: #EF4444; }
.av-c6 { background: #EC4899; }

.activity-body { flex: 1; min-width: 0; }
.activity-text {
    font-size: 12.5px; color: var(--text-1); line-height: 1.4;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.activity-text strong { font-weight: 600; }
.activity-time { font-size: 11px; color: var(--text-3); margin-top: 2px; }

/* ─── Overdue / Deadline Panel ───────────────── */
.dash-panel-badge {
    min-width: 22px; height: 22px; border-radius: 99px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; padding: 0 6px;
}
.badge-red   { background: #EF4444; color: #fff; }
.badge-amber { background: #F59E0B; color: #fff; }

.panel-title-overdue  { color: #F97316; display: flex; align-items: center; gap: 7px; }
.panel-title-overdue svg { width: 16px; height: 16px; }
.panel-title-deadline { color: var(--text-1); display: flex; align-items: center; gap: 7px; }
.panel-title-deadline svg { width: 16px; height: 16px; }

.deadline-row {
    display: flex; align-items: flex-start;
    justify-content: space-between;
    background: #FFFBEB;
    border-radius: 8px;
    padding: 10px 14px; margin-bottom: 7px; gap: 10px;
}
.deadline-row:last-child { margin-bottom: 0; }
.deadline-info { flex: 1; min-width: 0; }
.deadline-title {
    font-size: 13px; font-weight: 500; color: var(--text-1);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.deadline-sub { font-size: 11px; color: var(--text-3); margin-top: 2px; }
.deadline-date { font-size: 12px; color: #F59E0B; font-weight: 500; white-space: nowrap; flex-shrink: 0; }

.dash-empty-msg { font-size: 13px; color: var(--text-3); padding: 16px 0; }

/* ─── Report: Metric Cards ───────────────────── */
.dash-metrics-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 18px;
}

.dash-metric-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 18px 20px;
}
.dash-metric-label { font-size: 12px; color: var(--text-3); margin-bottom: 8px; }
.dash-metric-value { font-size: 28px; font-weight: 700; color: var(--text-1); margin-bottom: 10px; }
.dash-metric-value span { font-size: 16px; font-weight: 500; color: var(--text-2); margin-left: 2px; }

.dash-progress-track {
    height: 5px; background: #F3F4F6; border-radius: 99px; overflow: hidden;
}
.dash-progress-fill { height: 100%; border-radius: 99px; }
.pf-blue  { background: #3B82F6; }
.pf-green { background: #10B981; }

/* ─── Chart containers ───────────────────────── */
.chart-wrap {
    position: relative; width: 100%;
}

/* ─── Recurring Performance ──────────────────── */
.recurring-perf-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px; padding-top: 4px;
}
.recurring-perf-item { }
.recurring-perf-label { font-size: 12px; color: var(--text-3); margin-bottom: 4px; }
.recurring-perf-value { font-size: 24px; font-weight: 700; color: var(--text-1); }
</style>