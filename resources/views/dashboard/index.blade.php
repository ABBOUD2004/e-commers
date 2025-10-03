@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* (CSS احتفظت به نظيفاً ومنسقاً — يمكنك تعديل الألوان إذا تحب) */
.dashboard-shell { display:flex; min-height:100vh; background:#f5f6fa; font-family:'Poppins',sans-serif; }
.sidebar { width:250px; background:#111827; color:#fff; padding:20px; display:flex; flex-direction:column; justify-content:space-between; }
.brand { display:flex; align-items:center; gap:12px; margin-bottom:30px; }
.brand .logo { background:#3b82f6; width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:700; }
.nav-item { padding:10px; border-radius:8px; margin-bottom:6px; display:flex; align-items:center; gap:10px; color:#9ca3af; text-decoration:none; }
.main-content { flex:1; padding:25px; overflow:auto; }
.header-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
.metrics-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin-bottom:25px; }
.metric-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,.08); text-align:center; }
.metric-title { font-size:14px; color:#6b7280; }
.metric-value { font-size:22px; font-weight:700; margin-top:8px; }
.quick-filters { display:flex; gap:10px; margin-bottom:25px; flex-wrap:wrap; }
.quick-filters .btn { border-radius:8px; font-weight:500; }
.charts-row { display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:25px; }
.chart-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.08); }
.recent-card { background:#fff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.08); margin-bottom:20px; overflow:hidden; }
.card-header-custom { padding:15px 20px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; font-weight:600; }
.table th { font-weight:600; font-size:13px; color:#6b7280; }
.table td { font-size:14px; vertical-align:middle; }
.badge { font-size:12px; }
@media (max-width:900px){ .charts-row{ grid-template-columns:1fr; } .sidebar{ display:none; } }
</style>

<div class="dashboard-shell">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div>
            <div class="brand">
                <div class="logo">MP</div>
                <div>
                    <div style="font-weight:700;">ManagerPro</div>
                    <div style="font-size:12px; color:#9ca3af;">Admin Panel</div>
                </div>
            </div>

            <div>
                <a href="#" class="nav-item active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="{{ route('admin.orders.index') }}" class="nav-item"><i class="bi bi-cart3"></i> Orders</a>
                <a href="{{ route('admin.users.index') }}" class="nav-item"><i class="bi bi-people"></i> Users</a>
                <a href="{{ route('admin.products.index') }}" class="nav-item"><i class="bi bi-box-seam"></i> Products</a>
                <a href="{{ route('admin.categories.index') }}" class="nav-item"><i class="bi bi-collection"></i> Categories</a>
                <a href="{{ route('admin.banners.index') }}" class="nav-item"><i class="bi bi-image"></i> Banners</a>
                <a href="#" class="nav-item"><i class="bi bi-graph-up"></i> Reports</a>
            </div>
        </div>

        <div style="font-size:13px; color:#9ca3af;">
            <div><i class="bi bi-flag"></i> Report Bug</div>
            <div><i class="bi bi-question-circle"></i> FAQ</div>
        </div>
    </aside>

    <!-- Main -->
    <main class="main-content">
        <!-- Header -->
        <div class="header-row">
            <div>
                <h3 style="margin:0;">لوحة التحكم</h3>
                <div style="font-size:14px; color:#6b7280;">مرحبًا بك في لوحة الإدارة</div>
            </div>

            <div style="display:flex; align-items:center; gap:15px;">
                <i class="bi bi-bell" style="font-size:20px; color:#9ca3af;"></i>
                <div style="display:flex; align-items:center; gap:8px;">
                    <img src="https://api.dicebear.com/6.x/initials/svg?seed=Admin" style="width:38px; height:38px; border-radius:8px;">
                    <div>
                        <div style="font-weight:600;">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div style="font-size:12px; color:#9ca3af;">Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrics -->
        <div class="metrics-row">
            <div class="metric-card"><div class="metric-title">Revenue</div><div class="metric-value">{{ number_format($salesTotal ?? 0, 2) }} EGP</div></div>
            <div class="metric-card"><div class="metric-title">Products</div><div class="metric-value">{{ $productsCount ?? 0 }}</div></div>
            <div class="metric-card"><div class="metric-title">Users</div><div class="metric-value">{{ $usersCount ?? 0 }}</div></div>
            <div class="metric-card"><div class="metric-title">Orders</div><div class="metric-value">{{ $ordersCount ?? 0 }}</div></div>
            <div class="metric-card"><div class="metric-title">Categories</div><div class="metric-value">{{ $categoriesCount ?? 0 }}</div></div>
            <div class="metric-card"><div class="metric-title">Banners</div><div class="metric-value">{{ $bannersCount ?? 0 }}</div></div>
        </div>

        <!-- Quick Filters (تذهب لأقسام الهوم عبر anchor) -->
        <div class="quick-filters">
            <a href="{{ url('/#new') }}" class="btn btn-primary btn-sm"><i class="bi bi-stars"></i> New Arrival ({{ $newArrivalsCount ?? 0 }})</a>
            <a href="{{ url('/#bestseller') }}" class="btn btn-warning btn-sm"><i class="bi bi-fire"></i> Bestseller ({{ $bestsellersCount ?? 0 }})</a>
            <a href="{{ url('/#featured') }}" class="btn btn-success btn-sm"><i class="bi bi-star-fill"></i> Featured ({{ $featuredCount ?? 0 }})</a>

            <div style="margin-left:auto; display:flex; gap:10px;">
                <div class="small" style="color:#6b7280; align-self:center;">Items Sold</div>
                <div class="metric-value" style="font-size:16px;">{{ $itemsSold ?? 0 }}</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-row">
            <div class="chart-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <div>
                        <div style="font-weight:700;">إيرادات الأسبوع</div>
                        <div class="small" style="color:#6b7280;">{{ number_format($totalRevenue ?? 0,2) }} EGP • Today: {{ number_format($todayRevenue ?? 0,2) }} EGP</div>
                    </div>
                    <div class="small" style="color:{{ ($revenueGrowth ?? 0) >= 0 ? '#10b981' : '#ef4444' }};">
                        {{ ($revenueGrowth ?? 0) }}%
                    </div>
                </div>
                <canvas id="revenueChart" height="160"></canvas>
            </div>

            <div class="chart-card">
                <div style="font-weight:700; margin-bottom:10px;">Orders Status</div>
                <canvas id="ordersChart" height="200"></canvas>
                <div style="display:flex; justify-content:space-around; margin-top:12px; color:#6b7280;">
                    <div>Pending: {{ $ordersStatusData['pending'] ?? 0 }}</div>
                    <div>Approved: {{ $ordersStatusData['approved'] ?? 0 }}</div>
                    <div>Cancelled: {{ $ordersStatusData['cancelled'] ?? 0 }}</div>
                </div>
            </div>
        </div>

        <!-- تبويبات فلترة (تذهب لصفحة إدارة المنتجات) -->
        <ul class="nav nav-pills mb-3" id="productTabs">
            <li class="nav-item">
                <a class="nav-link {{ request('filter') == '' ? 'active' : '' }}" href="{{ route('admin.products.index') }}">الكل</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('filter') == 'new' ? 'active' : '' }}" href="{{ route('admin.products.index', ['filter' => 'new']) }}">New</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('filter') == 'bestseller' ? 'active' : '' }}" href="{{ route('admin.products.index', ['filter' => 'bestseller']) }}">Bestseller</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('filter') == 'featured' ? 'active' : '' }}" href="{{ route('admin.products.index', ['filter' => 'featured']) }}">Featured</a>
            </li>
        </ul>

        <!-- جدول المنتجات (آخر X منتجات) -->
        <div class="row mb-4">
    <!-- New Arrival -->
    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">✨ New Arrival</h5>
                <p class="card-text fs-3 fw-bold text-primary">{{ $newArrivalsCount }}</p>
            </div>
        </div>
    </div>

    <!-- Bestseller -->
    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">🔥 Bestseller</h5>
                <p class="card-text fs-3 fw-bold text-warning">{{ $bestsellersCount }}</p>
            </div>
        </div>
    </div>

    <!-- Featured -->
    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">⭐ Featured</h5>
                <p class="card-text fs-3 fw-bold text-success">{{ $featuredCount }}</p>
            </div>
        </div>
    </div>
</div>

<!-- جدول آخر المنتجات -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📦 آخر المنتجات</h5>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-light">➕ إضافة منتج جديد</a>
    </div>

    <div class="card-body">

        {{-- أزرار الفلاتر --}}
        <div class="mb-3 text-center">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm mx-1">الكل</a>
            <a href="{{ route('admin.products.index', ['filter' => 'new']) }}" class="btn btn-outline-primary btn-sm mx-1">✨ New Arrival</a>
            <a href="{{ route('admin.products.index', ['filter' => 'bestseller']) }}" class="btn btn-outline-warning btn-sm mx-1">🔥 Bestseller</a>
            <a href="{{ route('admin.products.index', ['filter' => 'featured']) }}" class="btn btn-outline-success btn-sm mx-1">⭐ Featured</a>
        </div>

        {{-- جدول المنتجات --}}
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                        <th>السعر بعد الخصم</th>
                        <th>الحالة</th>
                        <th>خيارات</th>
                        <th>تاريخ الإضافة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestProducts as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->price,2) }} EGP</td>
                            <td>{{ $product->final_price ? number_format($product->final_price,2) : '-' }} EGP</td>
                            <td>
                                @if($product->is_new)
                                    <span class="badge bg-primary">New Arrival</span>
                                @endif
                                @if($product->is_bestseller)
                                    <span class="badge bg-warning text-dark">Bestseller</span>
                                @endif
                                @if($product->is_featured)
                                    <span class="badge bg-success">Featured</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning mb-1">تعديل</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mb-1">حذف</button>
                                </form>
                            </td>
                            <td>{{ $product->created_at ? $product->created_at->format('Y-m-d') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">لا توجد منتجات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


        <!-- آخر الطلبات -->
        <div class="recent-card">
            <div class="card-header-custom">
                آخر الطلبات
                <a href="{{ route('admin.orders.index') }}" class="btn btn-link btn-sm">عرض الكل</a>
            </div>
            <div class="p-3">
                <table class="table table-hover">
                    <thead><tr><th>#</th><th>المستخدم</th><th>الإجمالي</th><th>الحالة</th><th>تاريخ</th></tr></thead>
                    <tbody>
                        @forelse($latestOrders as $o)
                        <tr>
                            <td>{{ $o->id }}</td>
                            <td>{{ optional($o->user)->name ?? '-' }}</td>
                            <td>{{ number_format($o->total ?? 0, 2) }} EGP</td>
                            <td>
                                @php $s = $o->status ?? 'pending'; @endphp
                                <span class="badge
                                    @if($s == 'pending') bg-warning text-dark
                                    @elseif(in_array($s, ['approved','completed'])) bg-success
                                    @elseif(in_array($s, ['cancelled','rejected'])) bg-secondary
                                    @else bg-light text-dark @endif">
                                    {{ ucfirst($s) }}
                                </span>
                            </td>
                            <td>{{ $o->created_at ? $o->created_at->format('Y-m-d') : '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">لا توجد طلبات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // بيانات من Controller -> JS
    const revenueLabels = {!! json_encode($revenueLabels ?? ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']) !!};
    const revenueData   = {!! json_encode($revenueData ?? [0,0,0,0,0,0,0]) !!};
    const ordersStatus  = {!! json_encode(array_values($ordersStatusData ?? ['pending'=>0,'approved'=>0,'cancelled'=>0])) !!};

    // Revenue line
    (function(){
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0,0,0,300);
        gradient.addColorStop(0, 'rgba(59,130,246,0.18)');
        gradient.addColorStop(1, 'rgba(59,130,246,0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Revenue',
                    data: revenueData,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display:false } },
                scales: {
                    x: { grid:{ display:false } },
                    y: { grid:{ color:'rgba(0,0,0,0.04)' } }
                }
            }
        });
    })();

    // Orders donut
    (function(){
        const ctx2 = document.getElementById('ordersChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Pending','Approved','Cancelled'],
                datasets: [{
                    data: ordersStatus,
                    backgroundColor: ['#f59e0b','#10b981','#9ca3af'],
                    borderWidth: 0
                }]
            },
            options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
        });
    })();
</script>
@endsection
