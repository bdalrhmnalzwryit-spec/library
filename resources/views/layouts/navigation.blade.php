<aside class="app-sidebar" aria-label="القائمة الرئيسية">
    <a class="sidebar-brand" href="{{ route('dashboard') }}">
        <span class="brand-mark" aria-hidden="true">ك</span>
        <span class="sidebar-brand-copy">
            <strong>مكتبة</strong>
            <small>نظام إدارة المكتبة</small>
        </span>
    </a>

    <div class="sidebar-section-label">القائمة الرئيسية</div>
    <nav class="sidebar-nav">
        <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <x-ui.icon name="dashboard" /><span>لوحة التحكم</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
            <x-ui.icon name="book" /><span>إدارة الكتب</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">
            <x-ui.icon name="users" /><span>الأعضاء</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">
            <x-ui.icon name="loan" /><span>الإعارات</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-help">
            <span class="sidebar-help-icon"><x-ui.icon name="bell" /></span>
            <strong>متابعة الإعارات</strong>
            <span>راجع الإعارات المتأخرة بانتظام.</span>
            <a href="{{ route('loans.index', ['status' => 'overdue']) }}">عرض المتأخرة <x-ui.icon name="arrow" /></a>
        </div>
        <div class="sidebar-user">
            <span class="user-avatar">{{ \Illuminate\Support\Str::substr(Auth::user()->name, 0, 1) }}</span>
            <span><strong>{{ Auth::user()->name }}</strong><small>مستخدم النظام</small></span>
            <a href="{{ route('profile.edit') }}" aria-label="الملف الشخصي"><x-ui.icon name="user" /></a>
        </div>
    </div>
</aside>
