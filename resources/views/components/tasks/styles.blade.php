{{--
    resources/views/components/tasks/styles.blade.php
    Shared CSS — dipanggil via @push('styles') di setiap halaman Tasks
--}}
<style>
/* ─── Page Header ───────────────────────────── */
.task-pg-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 26px 28px 0;
    gap: 12px;
}
.task-pg-title    { font-size: 21px; font-weight: 600; letter-spacing: -.3px; color: var(--text-1); }
.task-pg-subtitle { font-size: 12.5px; color: var(--text-3); margin-top: 3px; }

/* ─── Toolbar ───────────────────────────────── */
.task-toolbar { display: flex; align-items: center; gap: 9px; }

.task-search-wrap {
    display: flex; align-items: center; gap: 7px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 7px 12px;
    width: 200px;
    transition: border-color .15s;
}
.task-search-wrap:focus-within { border-color: var(--accent); }
.task-search-wrap svg { width: 14px; height: 14px; color: var(--text-3); flex-shrink: 0; }
.task-search-wrap input {
    border: none; outline: none;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-1);
    background: transparent; width: 100%;
}
.task-search-wrap input::placeholder { color: var(--text-3); }

.task-select {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 7px 30px 7px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-1);
    cursor: pointer; outline: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
}

.task-btn-new {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--accent);
    color: #fff; border: none; border-radius: 8px;
    padding: 8px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13.5px; font-weight: 500;
    cursor: pointer; text-decoration: none;
    white-space: nowrap; transition: background .15s;
}
.task-btn-new:hover { background: var(--accent-dark); color: #fff; }
.task-btn-new svg { width: 15px; height: 15px; }

/* ─── Tabs ──────────────────────────────────── */
.task-tabs-bar { padding: 18px 28px 0; }

.task-tabs {
    display: flex;
    background: #F3F4F6;
    border-radius: 10px;
    padding: 4px;
    width: fit-content;
    gap: 2px;
}

.task-tab {
    padding: 6px 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 400;
    color: var(--text-2);
    background: transparent; border: none;
    border-radius: 7px; cursor: pointer;
    text-decoration: none; display: inline-block;
    transition: background .15s, color .12s;
    white-space: nowrap;
}
.task-tab:hover { color: var(--text-1); }
.task-tab.active {
    background: #ffffff;
    color: var(--text-1); font-weight: 600;
    box-shadow: 0 1px 4px rgba(0,0,0,.08);
}
.task-tab.disabled { color: var(--text-3); cursor: default; pointer-events: none; }

/* ─── Content Body ──────────────────────────── */
.task-pg-body { padding: 20px 28px 32px; }

/* ─── Stat Cards ─────────────────────────────── */
.task-stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px; margin-bottom: 20px;
}
.task-stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 18px 12px; text-align: center;
}
.task-stat-num   { font-size: 26px; font-weight: 700; color: var(--text-1); line-height: 1; }
.task-stat-label { font-size: 12px; color: var(--text-3); margin-top: 5px; }

/* ─── Overview Panels ────────────────────────── */
.task-panels-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.task-panel {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 18px 18px 14px;
    min-height: 220px;
}

.task-panel-head {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}
.task-panel-title {
    display: flex; align-items: center; gap: 7px;
    font-size: 14px; font-weight: 600;
}
.task-panel-title svg { width: 16px; height: 16px; }
.panel-title-overdue  { color: #F97316; }
.panel-title-deadline { color: var(--text-1); }

.task-panel-badge {
    min-width: 22px; height: 22px;
    border-radius: 99px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; padding: 0 6px;
}
.badge-red   { background: #EF4444; color: #fff; }
.badge-amber { background: #F59E0B; color: #fff; }

.task-empty-msg { font-size: 13px; color: var(--text-3); padding: 16px 0; }

/* Deadline / overdue rows */
.deadline-row {
    display: flex; align-items: center;
    justify-content: space-between;
    background: #FFFBEB;
    border-radius: 8px;
    padding: 10px 14px; margin-bottom: 7px; font-size: 13px;
}
.deadline-row.overdue-row { background: #FEF2F2; }
.deadline-row:last-child  { margin-bottom: 0; }
.deadline-title { color: var(--text-1); font-weight: 400; flex: 1; min-width: 0;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 12px; }
.deadline-date  { font-size: 12px; color: #F59E0B; font-weight: 500; white-space: nowrap; }
.deadline-date.overdue { color: #EF4444; }

/* ─── Task Row (Recurring & Archive) ─────────── */
.task-list-head {
    display: flex; align-items: center;
    justify-content: space-between; margin-bottom: 16px;
}
.task-list-count { font-size: 13px; color: var(--text-2); }

.task-row {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 14px 18px;
    display: flex; align-items: center;
    gap: 14px; margin-bottom: 8px;
    transition: box-shadow .15s;
}
.task-row:hover { box-shadow: 0 2px 10px rgba(0,0,0,.06); }

.task-recur-icon { width: 28px; height: 28px; flex-shrink: 0; color: var(--accent); }
.task-recur-icon svg { width: 28px; height: 28px; }

.task-arch-circle {
    width: 12px; height: 12px; border-radius: 50%;
    background: var(--border); flex-shrink: 0;
}

.task-row-info  { flex: 1; min-width: 0; }
.task-row-title {
    font-size: 13.5px; font-weight: 500; color: var(--text-1);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.task-row-meta  { font-size: 12px; color: var(--text-3); margin-top: 2px; }

.task-row-actions { display: flex; align-items: center; gap: 7px; flex-shrink: 0; }

/* Badges */
.task-badge {
    display: inline-flex; align-items: center;
    padding: 4px 12px; border-radius: 99px;
    font-size: 12px; font-weight: 400;
    border: 1px solid var(--border);
    background: var(--card-bg); color: var(--text-2);
    white-space: nowrap;
}
.task-badge.badge-todo        { background: #F3F4F6; color: var(--text-2); border-color: var(--border); }
.task-badge.badge-inprogress  { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; }
.task-badge.badge-review      { background: #FEF9C3; color: #854D0E; border-color: #FDE047; }
.task-badge.badge-done        { background: #CCFBF1; color: #0F766E; border-color: #99F6E4; }

/* Archive buttons */
.task-btn-restore {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px; padding: 6px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12.5px; color: var(--text-2);
    cursor: pointer; transition: border-color .15s, color .12s;
    text-decoration: none; white-space: nowrap;
}
.task-btn-restore:hover { border-color: var(--accent); color: var(--accent); }
.task-btn-restore svg { width: 13px; height: 13px; }

.task-btn-delete {
    display: inline-flex; align-items: center; justify-content: center;
    background: none; border: none;
    width: 32px; height: 32px; border-radius: 7px;
    cursor: pointer; color: #EF4444; transition: background .12s;
}
.task-btn-delete:hover { background: #FEE2E2; }
.task-btn-delete svg   { width: 16px; height: 16px; }

/* ─── Modal ──────────────────────────────────── */
.modal-backdrop {
    position: fixed; inset: 0;
    background: rgba(0,0,0,.35);
    z-index: 300; display: none;
    align-items: center; justify-content: center;
}
.modal-backdrop.open { display: flex; }

.modal-box {
    background: var(--card-bg);
    border-radius: 14px;
    padding: 28px 28px 24px;
    width: 420px; max-width: calc(100vw - 32px);
    box-shadow: 0 20px 60px rgba(0,0,0,.18);
    animation: fadeUp .22s ease;
}
@keyframes fadeUp {
    from { opacity:0; transform: translateY(16px); }
    to   { opacity:1; transform: translateY(0); }
}

.modal-title   { font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-1); }
.form-group    { margin-bottom: 14px; }
.form-label    { display: block; font-size: 12.5px; color: var(--text-2); margin-bottom: 5px; font-weight: 500; }
.form-control  {
    width: 100%;
    background: var(--card-bg); border: 1px solid var(--border);
    border-radius: 8px; padding: 8px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-1);
    outline: none; transition: border-color .15s;
}
.form-control:focus { border-color: var(--accent); }

.modal-footer  { display: flex; justify-content: flex-end; gap: 9px; margin-top: 20px; }

.btn-cancel {
    padding: 8px 18px; background: none;
    border: 1px solid var(--border); border-radius: 8px;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: var(--text-2); transition: border-color .12s;
}
.btn-cancel:hover { border-color: var(--text-2); }

.btn-submit {
    padding: 8px 20px; background: var(--accent);
    color: #fff; border: none; border-radius: 8px;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 500; transition: background .15s;
}
.btn-submit:hover { background: var(--accent-dark); }

/* ─── Flash ──────────────────────────────────── */
.task-flash { margin: 10px 28px 0; padding: 9px 14px; border-radius: 7px; font-size: 13px; }
.task-flash-ok  { background: #D1FAE5; color: #065F46; border: 1px solid #6EE7B7; }
.task-flash-err { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
</style>