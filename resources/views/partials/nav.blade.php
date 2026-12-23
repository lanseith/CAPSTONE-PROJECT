<style>
    .topnav {
        background: #fff;
        border-bottom: 1px solid #000;
        padding: 14px 40px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: Inter, Arial, sans-serif;
    }
    .topnav a {
        color: #000;
        text-decoration: none;
        font-size: 18px;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 8px;
    }
    .topnav a:hover { background: #f0f0f0; }
    .topnav a.active { background: #000; color: #fff; }
    .topnav form { margin-left: auto; }
    .topnav button {
        background: #000;
        color: #fff;
        border: 1px solid #000;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<nav class="topnav">
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>

    @if (auth()->user()->role === 'admin')
        <a href="/employees" class="{{ request()->is('employees*') ? 'active' : '' }}">Employees</a>
        <a href="/documents" class="{{ request()->is('documents*') ? 'active' : '' }}">Documents</a>
        <a href="/audit-logs" class="{{ request()->is('audit-logs*') ? 'active' : '' }}">Audit Log</a>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'inhouse']))
        <a href="/clients" class="{{ request()->is('clients*') ? 'active' : '' }}">Clients</a>
        <a href="/deals" class="{{ request()->is('deals*') ? 'active' : '' }}">Deals</a>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'documentation']))
        <a href="/doc-tasks" class="{{ request()->is('doc-tasks*') ? 'active' : '' }}">Documentation</a>
    @endif

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Log out</button>
    </form>
</nav>