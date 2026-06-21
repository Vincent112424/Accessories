@extends('deliverer.layout')

@section('title', 'Deliverer Dashboard')

@section('styles')
<style>
  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
  }

  .page-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 24px;
    letter-spacing: 0.4px;
  }

  .status-pill {
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(38, 199, 199, 0.16);
    color: var(--teal-500);
    border: 1px solid rgba(38, 199, 199, 0.35);
    font-size: 13px;
    font-weight: 600;
  }

  .stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
  }

  .stat-card {
    background: linear-gradient(160deg, rgba(17, 26, 46, 0.95), rgba(22, 33, 59, 0.98));
    border-radius: 16px;
    border: 1px solid rgba(148, 163, 184, 0.2);
    padding: 18px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    box-shadow: 0 20px 40px rgba(3, 7, 18, 0.4);
  }

  .stat-card h4 {
    font-size: 14px;
    color: var(--slate-300);
    margin-bottom: 8px;
    font-weight: 500;
  }

  .stat-value {
    font-size: 28px;
    font-weight: 700;
  }

  .stat-meta {
    margin-top: 6px;
    font-size: 13px;
    color: rgba(226, 232, 240, 0.7);
  }

  .stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .icon-amber { background: rgba(245, 158, 11, 0.2); color: var(--amber-500); }
  .icon-blue { background: rgba(72, 166, 255, 0.2); color: var(--brand-500); }
  .icon-green { background: rgba(34, 197, 94, 0.2); color: var(--green-500); }
  .icon-teal { background: rgba(38, 199, 199, 0.2); color: var(--teal-500); }

  .delivery-card {
    background: rgba(17, 26, 46, 0.95);
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    padding: 18px;
    box-shadow: 0 22px 40px rgba(3, 7, 18, 0.4);
  }

  .delivery-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
  }

  .delivery-card-header h3 {
    font-size: 18px;
  }

  .delivery-list {
    display: grid;
    gap: 12px;
  }

  .delivery-item {
    display: grid;
    grid-template-columns: 28px 1fr auto;
    gap: 14px;
    align-items: center;
    padding: 12px 14px;
    border-radius: 14px;
    background: rgba(20, 31, 53, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.12);
  }

  .delivery-check {
    width: 22px;
    height: 22px;
    border-radius: 6px;
    border: 2px solid rgba(148, 163, 184, 0.45);
  }

  .delivery-check.checked {
    background: rgba(72, 166, 255, 0.25);
    border-color: var(--brand-500);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--brand-500);
    font-size: 12px;
  }

  .delivery-title {
    font-weight: 600;
    margin-bottom: 4px;
  }

  .delivery-meta {
    font-size: 12px;
    color: rgba(226, 232, 240, 0.7);
  }

  .tag {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
  }

  .tag-urgent { background: rgba(239, 68, 68, 0.2); color: #fecaca; }
  .tag-normal { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
  .tag-done { background: rgba(34, 197, 94, 0.2); color: #bbf7d0; }

  .view-link {
    color: var(--brand-400);
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
  }

  .view-link:hover { color: #b9ddff; }

  .fade-delay-1 { animation-delay: 0.1s; }
  .fade-delay-2 { animation-delay: 0.2s; }
  .fade-delay-3 { animation-delay: 0.3s; }
  .fade-delay-4 { animation-delay: 0.4s; }

  @media (max-width: 700px) {
    .delivery-item { grid-template-columns: 24px 1fr; }
    .delivery-item .tag { justify-self: start; }
  }
</style>
@endsection

@section('content')
  <div class="page-header fade-up">
    <div>
      <div class="page-title">Delivery Command Center</div>
      <div style="color: rgba(226, 232, 240, 0.7); font-size: 13px; margin-top: 4px;">
        @if (!empty($courierName))
          Courier: {{ $courierName }}
        @else
          You are logged in as deliverer. Manage your deliveries here.
        @endif
      </div>
    </div>
    <span class="status-pill"><i class="fas fa-location-arrow"></i> On duty</span>
  </div>

  <div class="stat-grid">
    <div class="stat-card fade-up fade-delay-1">
      <div>
        <h4>Pending Deliveries</h4>
        <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
        <div class="stat-meta"><i class="fas fa-box"></i> Assigned to you</div>
      </div>
      <span class="stat-icon icon-amber"><i class="fas fa-box"></i></span>
    </div>
    <div class="stat-card fade-up fade-delay-2">
      <div>
        <h4>In Transit</h4>
        <div class="stat-value">{{ $inTransitCount ?? 0 }}</div>
        <div class="stat-meta"><i class="fas fa-road"></i> On the way</div>
      </div>
      <span class="stat-icon icon-blue"><i class="fas fa-truck"></i></span>
    </div>
    <div class="stat-card fade-up fade-delay-3">
      <div>
        <h4>Delivered Today</h4>
        <div class="stat-value">{{ $deliveredTodayCount ?? 0 }}</div>
        <div class="stat-meta"><i class="fas fa-check"></i> Completed today</div>
      </div>
      <span class="stat-icon icon-green"><i class="fas fa-check"></i></span>
    </div>
    <div class="stat-card fade-up fade-delay-4">
      <div>
        <h4>Total This Week</h4>
        <div class="stat-value">{{ $deliveredWeekCount ?? 0 }}</div>
        <div class="stat-meta"><i class="fas fa-star"></i> Last 7 days</div>
      </div>
      <span class="stat-icon icon-teal"><i class="fas fa-chart-line"></i></span>
    </div>
  </div>

  <div class="delivery-card fade-up">
    <div class="delivery-card-header">
      <h3>Today's Deliveries</h3>
      <a class="view-link" href="{{ route('deliverer.deliveries') }}">View All</a>
    </div>
    <div class="delivery-list">
      @if (!isset($todayDeliveries) || $todayDeliveries->isEmpty())
        <div class="delivery-item">
          <span class="delivery-check"></span>
          <div>
            <div class="delivery-title"><i class="fas fa-truck"></i> No deliveries assigned yet</div>
            <div class="delivery-meta">Assignments will show up here once a courier is selected.</div>
          </div>
          <span class="tag tag-normal">Empty</span>
        </div>
      @else
        @foreach ($todayDeliveries as $order)
          <div class="delivery-item">
            <span class="delivery-check"></span>
            <div>
              <div class="delivery-title"><i class="fas fa-truck"></i> Order #{{ $order->id }} - Deliver to {{ $order->address ?? 'Address not set' }}</div>
              <div class="delivery-meta">Customer: {{ $order->name }} | Phone: {{ $order->phone ?? 'N/A' }}</div>
              <div class="delivery-meta">Status: {{ $order->delivery_status_label ?? 'Assigned' }}</div>
            </div>
            <span class="tag tag-normal">{{ $order->delivery_status_label ?? 'Assigned' }}</span>
          </div>
        @endforeach
      @endif
    </div>
  </div>
@endsection
