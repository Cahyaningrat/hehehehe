    <style>
    /* ─── Import ─────────────────────────── */
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&display=swap');

    /* ─── Root Variables ─────────────────── */
    :root {
        --tbl-radius:    10px;
        --tbl-row-h:     52px;
        --tbl-head-bg:   #F8F9FB;
        --tbl-row-hover: #F5F7FF;
        --tbl-border:    #ECEEF2;
        --tbl-shadow:    0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);

        --pri-high-bg:    #FFF0F0; --pri-high-fg:    #C0392B;
        --pri-medium-bg:  #FFF8ED; --pri-medium-fg:  #C27803;
        --pri-low-bg:     #EDFFF5; --pri-low-fg:     #117A42;
        --pri-none-bg:    #F2F3F5; --pri-none-fg:    #6B7280;

        --st-todo-bg:       #F2F3F5; --st-todo-fg:       #6B7280;
        --st-progress-bg:   #E8FBF7; --st-progress-fg:   #0D7A65;
        --st-review-bg:     #FEFCE6; --st-review-fg:     #7B5E1A;
        --st-done-bg:       #EAFAF1; --st-done-fg:       #1A7A45;
    }

    /* ─── Wrapper ────────────────────────── */
    .task-table-wrap {
        background    : #fff;
        border        : 1px solid var(--tbl-border);
        border-radius : var(--tbl-radius);
        box-shadow    : var(--tbl-shadow);
        overflow-x    : auto;
        overflow-y    : visible;
    }

    /* ─── Table base ─────────────────────── */
    .task-table {
        width           : 100%;
        border-collapse : collapse;
        font-family     : 'Geist', 'DM Sans', sans-serif;
        font-size       : 13px;
        min-width       : 900px;
    }

    /* ─── Header ─────────────────────────── */
    .task-table thead tr {
        border-bottom : 1.5px solid var(--tbl-border);
    }
    .task-table thead th {
        padding        : 0 14px;
        height         : 40px;
        text-align     : left;
        font-size      : 11px;
        font-weight    : 600;
        color          : #9CA3AF;
        white-space    : nowrap;
        user-select    : none;
        text-transform : uppercase;
        letter-spacing : 0.06em;
        background     : var(--tbl-head-bg);
        position       : sticky;
        top            : 0;
    }
    .task-table thead th:first-child {
        padding-left  : 20px;
        width         : 44px;
        border-radius : var(--tbl-radius) 0 0 0;
    }
    .task-table thead th:last-child {
        padding-right : 16px;
        width         : 44px;
        border-radius : 0 var(--tbl-radius) 0 0;
    }

    /* ─── Rows ───────────────────────────── */
    .task-table tbody tr {
        border-bottom : 1px solid var(--tbl-border);
        transition    : background 0.1s ease;
        cursor        : default;
    }
    .task-table tbody tr:last-child {
        border-bottom : none;
    }
    .task-table tbody tr:hover {
        background : var(--tbl-row-hover);
    }

    .task-table tbody td {
        padding        : 0 14px;
        height         : var(--tbl-row-h);
        color          : #374151;
        vertical-align : middle;
    }
    .task-table tbody td:first-child { padding-left: 20px; }
    .task-table tbody td:last-child  { padding-right: 16px; }

    /* ─── Checkbox ───────────────────────── */
    .tbl-check {
        width         : 18px;
        height        : 18px;
        border-radius : 50%;
        border        : 2px solid #D1D5DB;
        display       : inline-flex;
        align-items   : center;
        justify-content: center;
        flex-shrink   : 0;
        cursor        : pointer;
        transition    : border-color .15s, background .15s, transform .1s;
    }
    .tbl-check:hover {
        border-color : #6366F1;
        transform    : scale(1.1);
    }
    .tbl-check.checked {
        background   : #6366F1;
        border-color : #6366F1;
    }
    .tbl-check.checked::after {
        content    : '';
        width      : 5px;
        height     : 9px;
        border     : 2px solid #fff;
        border-top : none;
        border-left: none;
        transform  : rotate(45deg) translateY(-1px);
        display    : block;
    }

    /* ─── Task Title ─────────────────────── */
    .tbl-title {
        font-size   : 13px;
        font-weight : 500;
        color       : #111827;
        cursor      : pointer;
        display     : inline-block;
        width       : 100%;
        transition  : background 0.15s;
        padding     : 4px 0;
        margin      : -4px 0;
        border-radius: 4px;
    }
    .tbl-title:hover {
        background  : rgba(99, 102, 241, 0.08);
    }
    .tbl-title.completed {
        text-decoration : line-through;
        color           : #9CA3AF;
    }

    /* Title input inline */
    .title-inline-input {
        width         : 100%;
        border        : 1px solid #6366F1;
        background    : #fff;
        font-family   : inherit;
        font-size     : 13px;
        font-weight   : 500;
        color         : #111827;
        padding       : 6px 8px;
        margin        : -4px 0;
        border-radius : 6px;
        outline       : none;
        box-shadow    : 0 0 0 2px rgba(99, 102, 241, 0.2);
    }

    /* ─── Assignee ───────────────────────── */
    .tbl-avatar {
        width           : 26px;
        height          : 26px;
        border-radius   : 50%;
        display         : flex;
        align-items     : center;
        justify-content : center;
        font-size       : 9.5px;
        font-weight     : 600;
        color           : #fff;
        flex-shrink     : 0;
        text-transform  : uppercase;
        letter-spacing  : 0.02em;
    }
    .av-teal   { background: linear-gradient(135deg,#2DD4BF,#0D9488); }
    .av-blue   { background: linear-gradient(135deg,#60A5FA,#2563EB); }
    .av-purple { background: linear-gradient(135deg,#A78BFA,#7C3AED); }
    .av-pink   { background: linear-gradient(135deg,#F472B6,#DB2777); }
    .av-green  { background: linear-gradient(135deg,#34D399,#059669); }
    .av-amber  { background: linear-gradient(135deg,#FBBF24,#D97706); }

    /* ─── Badges ─────────────────────────── */
    .tbl-priority,
    .tbl-status {
        display         : inline-flex;
        align-items     : center;
        gap             : 5px;
        padding         : 3px 10px;
        border-radius   : 20px;
        font-size       : 11.5px;
        font-weight     : 500;
        white-space     : nowrap;
        transition      : filter .12s, transform .1s;
        cursor          : pointer;
    }
    .tbl-priority:hover,
    .tbl-status:hover {
        filter : brightness(0.95);
        transform: scale(1.02);
    }
    .tbl-priority::before,
    .tbl-status::before {
        content       : '';
        width         : 5px;
        height        : 5px;
        border-radius : 50%;
        display       : inline-block;
        flex-shrink   : 0;
    }

    /* Priority colours */
    .pri-high   { background: var(--pri-high-bg);   color: var(--pri-high-fg); }
    .pri-high::before   { background: var(--pri-high-fg); }
    .pri-medium { background: var(--pri-medium-bg); color: var(--pri-medium-fg); }
    .pri-medium::before { background: var(--pri-medium-fg); }
    .pri-low    { background: var(--pri-low-bg);    color: var(--pri-low-fg); }
    .pri-low::before    { background: var(--pri-low-fg); }
    .pri-none   { background: var(--pri-none-bg);   color: var(--pri-none-fg); }
    .pri-none::before   { background: var(--pri-none-fg); }

    /* Status colours */
    .st-todo       { background: var(--st-todo-bg);     color: var(--st-todo-fg); }
    .st-todo::before       { background: var(--st-todo-fg); }
    .st-inprogress { background: var(--st-progress-bg); color: var(--st-progress-fg); }
    .st-inprogress::before { background: var(--st-progress-fg); }
    .st-review     { background: var(--st-review-bg);   color: var(--st-review-fg); }
    .st-review::before     { background: var(--st-review-fg); }
    .st-done       { background: var(--st-done-bg);     color: var(--st-done-fg); }
    .st-done::before       { background: var(--st-done-fg); }

    /* ─── Due Date ───────────────────────── */
    .tbl-due {
        font-size   : 12.5px;
        color       : #6B7280;
        white-space : nowrap;
        display     : flex;
        align-items : center;
        gap         : 5px;
        cursor      : pointer;
    }
    .tbl-due:hover {
        color : #6366F1;
    }
    .tbl-due::before {
        content       : '';
        width         : 12px;
        height        : 12px;
        flex-shrink   : 0;
        background    : currentColor;
        opacity       : 0.4;
        mask          : url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E") center/contain no-repeat;
        -webkit-mask  : url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E") center/contain no-repeat;
    }
    .tbl-due.overdue {
        color       : #DC2626;
        font-weight : 500;
    }

    /* ─── Row number ─────────────────────── */
    .tbl-rownum {
        font-size    : 11px;
        color        : #C4C9D4;
        font-weight  : 400;
        display      : block;
        text-align   : right;
        padding-right: 4px;
    }
    .task-table tbody tr:hover .tbl-rownum   { display: none; }
    .task-table tbody tr:hover .tbl-check    { display: inline-flex; }
    .tbl-check                               { display: none; }
    .task-table tbody tr .tbl-check.checked  { display: inline-flex; }
    .task-table tbody tr .tbl-check.checked ~ .tbl-rownum { display: none; }

    /* ─── Kebab Menu ─────────────────────── */
    .tbl-menu {
        background    : none;
        border        : none;
        cursor        : pointer;
        color         : #9CA3AF;
        padding       : 5px;
        border-radius : 6px;
        line-height   : 0;
        transition    : all .15s;
        opacity       : 0;
    }
    .task-table tbody tr:hover .tbl-menu { opacity: 1; }
    .tbl-menu:hover {
        background : #EEF0F4;
        color      : #374151;
    }
    .tbl-menu svg { width: 14px; height: 14px; }

    /* ─── CUSTOM DROPDOWN ────────────────── */
    .dd-wrap {
        position   : relative;
        display    : inline-flex;
        width      : 100%;
    }

    .dd-trigger {
        display         : inline-flex;
        align-items     : center;
        gap             : 6px;
        cursor          : pointer;
        border          : 1.5px dashed transparent;
        border-radius   : 8px;
        padding         : 4px 8px;
        margin          : 0 -8px;
        transition      : border-color .15s, background .15s;
        outline         : none;
        width           : 100%;
        background      : transparent;
        font-family     : inherit;
        font-size       : 12.5px;
        color           : #4B5563;
    }
    .dd-trigger:hover {
        border-color : rgba(99,102,241,.3);
        background   : rgba(99,102,241,.04);
    }
    .dd-trigger.is-badge {
        width        : auto;
        margin       : 0;
        padding      : 3px 10px;
        border-radius: 20px;
        font-size    : 11.5px;
        font-weight  : 500;
        border-style : solid;
        border-width : 1.5px;
    }
    .dd-trigger.is-badge:hover {
        filter : brightness(.94);
        border-style : solid;
    }
    .dd-trigger .dd-chevron {
        margin-left : auto;
        flex-shrink : 0;
        transition  : transform .18s;
        opacity     : 0;
        width       : 12px;
        height      : 12px;
    }
    .dd-trigger:hover .dd-chevron,
    .dd-open .dd-trigger .dd-chevron { opacity: .5; }
    .dd-open .dd-trigger .dd-chevron { transform: rotate(180deg); }

    .dd-menu {
        position      : absolute;
        top           : calc(100% + 6px);
        left          : 0;
        z-index       : 9999;
        background    : #fff;
        border        : 1px solid #E5E7EB;
        border-radius : 10px;
        box-shadow    : 0 8px 28px rgba(0,0,0,.11), 0 2px 8px rgba(0,0,0,.06);
        min-width     : 175px;
        padding       : 5px;
        animation     : ddIn .14s cubic-bezier(.22,1,.36,1);
    }
    @keyframes ddIn {
        from { opacity: 0; transform: translateY(-6px) scale(.97); }
        to   { opacity: 1; transform: translateY(0)    scale(1); }
    }

    .dd-item {
        display       : flex;
        align-items   : center;
        gap           : 8px;
        padding       : 7px 10px;
        border-radius : 7px;
        font-size     : 12.5px;
        cursor        : pointer;
        color         : #374151;
        transition    : background .1s;
        position      : relative;
    }
    .dd-item:hover { background: #F3F4F6; }
    .dd-item.active {
        background : #EEF0FF;
        color      : #4F46E5;
        font-weight: 500;
    }
    .dd-item.active::after {
        content    : '✓';
        position   : absolute;
        right      : 10px;
        font-size  : 11px;
        color      : #6366F1;
    }
    .dd-sep {
        height     : 1px;
        background : #F3F4F6;
        margin     : 3px 0;
    }

    .dd-proj-dot {
        width         : 8px;
        height        : 8px;
        border-radius : 50%;
        flex-shrink   : 0;
    }

    .dd-avatar {
        width           : 22px;
        height          : 22px;
        border-radius   : 50%;
        display         : flex;
        align-items     : center;
        justify-content : center;
        font-size       : 8.5px;
        font-weight     : 600;
        color           : #fff;
        flex-shrink     : 0;
        text-transform  : uppercase;
    }

    /* ─── Loading Spinner ────────────────── */
    .loading-spinner-sm {
        display       : inline-block;
        width         : 13px;
        height        : 13px;
        border        : 2px solid rgba(99,102,241,.25);
        border-top    : 2px solid #6366F1;
        border-radius : 50%;
        animation     : _spin .5s linear infinite;
    }
    @keyframes _spin { to { transform: rotate(360deg); } }

    /* ─── Empty State ────────────────────── */
    .tbl-empty {
        text-align    : center;
        padding       : 64px 20px;
    }
    .tbl-empty-icon  { font-size: 36px; margin-bottom: 12px; opacity: .35; }
    .tbl-empty-text  { font-size: 14px; color: #9CA3AF; }

    /* ─── Context Menu ───────────────────── */
    .ctx-menu {
        position      : fixed;
        background    : #fff;
        border        : 1px solid #E5E7EB;
        border-radius : 8px;
        box-shadow    : 0 8px 24px rgba(0,0,0,.12), 0 2px 6px rgba(0,0,0,.08);
        z-index       : 9999;
        min-width     : 168px;
        padding       : 4px;
        animation     : ctxIn .12s ease;
    }
    @keyframes ctxIn {
        from { opacity: 0; transform: scale(.95) translateY(-4px); }
        to   { opacity: 1; transform: scale(1)  translateY(0); }
    }
    .ctx-item {
        display       : flex;
        align-items   : center;
        gap           : 10px;
        padding       : 8px 12px;
        font-size     : 13px;
        border-radius : 6px;
        cursor        : pointer;
        color         : #374151;
        transition    : background .1s;
    }
    .ctx-item:hover        { background: #F3F4F6; }
    .ctx-item.danger       { color: #DC2626; }
    .ctx-item.danger:hover { background: #FEF2F2; }
    .ctx-sep { height: 1px; background: #F3F4F6; margin: 3px 0; }

    /* ─── Notification ───────────────────── */
    .task-notification {
        position      : fixed;
        top           : 20px;
        right         : 20px;
        padding       : 11px 18px;
        border-radius : 8px;
        font-size     : 13px;
        font-weight   : 500;
        z-index       : 10000;
        display       : flex;
        align-items   : center;
        gap           : 8px;
        box-shadow    : 0 4px 12px rgba(0,0,0,.1);
        animation     : ntfIn .25s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes ntfIn  { from { transform: translateX(110%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes ntfOut { from { transform: translateX(0);    opacity: 1; } to { transform: translateX(110%); opacity: 0; } }
    .ntf-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
    .ntf-error   { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }

    /* ─── Add Task Row Styles ─────────────────── */
    .add-task-row td {
        background: #F9FAFB;
        border-top: 1px solid var(--tbl-border);
        padding: 8px 14px !important;
    }

    .add-task-form {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        flex-wrap: wrap;
    }

    .add-task-wrap {
        position: relative;
        display: inline-flex;
        min-width: 120px;
    }

    .add-task-trigger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        border: 1.5px dashed transparent;
        border-radius: 8px;
        padding: 4px 8px;
        transition: border-color .15s, background .15s;
        outline: none;
        background: transparent;
        font-family: 'Geist', 'DM Sans', sans-serif;
        font-size: 12.5px;
        color: #4B5563;
        white-space: nowrap;
    }

    .add-task-trigger:hover {
        border-color: rgba(99,102,241,.3);
        background: rgba(99,102,241,.04);
    }

    .add-task-trigger.is-badge {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 500;
        border-style: solid;
        border-width: 1.5px;
    }

    .add-task-trigger.is-badge:hover {
        filter: brightness(.94);
    }

    .add-task-trigger .add-chevron {
        margin-left: 4px;
        flex-shrink: 0;
        transition: transform .18s;
        opacity: 0;
        width: 12px;
        height: 12px;
    }

    .add-task-trigger:hover .add-chevron,
    .add-open .add-task-trigger .add-chevron {
        opacity: .5;
    }

    .add-open .add-task-trigger .add-chevron {
        transform: rotate(180deg);
    }

    .add-task-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 9999;
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        box-shadow: 0 8px 28px rgba(0,0,0,.11), 0 2px 8px rgba(0,0,0,.06);
        min-width: 175px;
        padding: 5px;
        animation: ddIn .14s cubic-bezier(.22,1,.36,1);
    }

    .add-task-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 12.5px;
        cursor: pointer;
        color: #374151;
        transition: background .1s;
        position: relative;
    }

    .add-task-item:hover {
        background: #F3F4F6;
    }

    .add-task-item.active {
        background: #EEF0FF;
        color: #4F46E5;
        font-weight: 500;
    }

    .add-task-item.active::after {
        content: '✓';
        position: absolute;
        right: 10px;
        font-size: 11px;
        color: #6366F1;
    }

    .add-proj-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .add-avatar {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8.5px;
        font-weight: 600;
        color: #fff;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .add-task-input {
        flex: 2;
        min-width: 180px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        font-family: 'Geist', 'DM Sans', sans-serif;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .add-task-input:focus {
        outline: none;
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .add-task-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #6366F1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s;
        white-space: nowrap;
    }

    .add-task-btn:hover {
        background: #4F46E5;
        transform: translateY(-1px);
    }

    .add-task-btn:active {
        transform: translateY(0);
    }

    .cancel-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #F3F4F6;
        color: #374151;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
    }

    .cancel-add-btn:hover {
        background: #E5E7EB;
    }

    .inline-add-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        margin-top: 8px;
        background: transparent;
        border: 1px dashed var(--border);
        border-radius: 8px;
        color: var(--text-3);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
        width: 100%;
        justify-content: center;
    }

    .inline-add-btn:hover {
        background: #F9FAFB;
        border-color: #6366F1;
        color: #6366F1;
    }

    .inline-add-btn svg {
        width: 16px;
        height: 16px;
    }

    /* ─── Delete Modal Styles ─────────────────── */
    #delete-task-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 10001;
        display: none;
        align-items: center;
        justify-content: center;
    }

    #delete-task-modal .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        overflow: hidden;
    }

    #confirm-delete-btn:hover {
        background: #B91C1C;
        transform: translateY(-1px);
    }

    #confirm-delete-btn:active {
        transform: translateY(0);
    }
    </style>