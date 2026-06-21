@extends('deliverer.layout')

@section('title', 'Delivery History')

@section('styles')
<style>
  .history-panel {
    background: rgba(17, 26, 46, 0.95);
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    padding: 20px;
    box-shadow: 0 22px 40px rgba(3, 7, 18, 0.4);
  }

  .history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
  }

  .history-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
  }

  .history-list {
    display: grid;
    gap: 12px;
  }

  .history-item {
    display: grid;
    grid-template-columns: 1.3fr 1fr 1fr;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 14px;
    background: rgba(20, 31, 53, 0.85);
    border: 1px solid rgba(148, 163, 184, 0.12);
    font-size: 14px;
  }

  .history-date {
    font-size: 12px;
    color: rgba(226, 232, 240, 0.7);
  }

  @media (max-width: 840px) {
    .history-item { grid-template-columns: 1fr; }
  }
</style>
@endsection

@section('content')
  <div class="history-panel fade-up">
    <div class="history-header">
      <div>
        <div class="history-title">Delivery History</div>
        <div style="color: rgba(226, 232, 240, 0.7); font-size: 13px; margin-top: 4px;">Review your completed deliveries.</div>
      </div>
      <div style="color: rgba(226, 232, 240, 0.7); font-size: 13px;">Last 7 days</div>
    </div>

    <div class="history-list">
      @if (!isset($orders) || $orders->isEmpty())
        <div class="history-item">
          <div>No deliveries completed yet.</div>
          <div></div>
          <div></div>
        </div>
      @else
        @foreach ($orders as $order)
          <div class="history-item">
            <div>
              <div><strong>#{{ $order->id }}</strong> Delivered to {{ $order->address ?? 'Address not set' }}</div>
              <div class="history-date">Completed: {{ optional($order->updated_at)->format('M d, Y - h:i A') }}</div>
            </div>
            <div>Customer: {{ $order->name }}</div>
            <div>Status: Completed</div>
          </div>
        @endforeach
      @endif
    </div>
  </div>
@endsection
