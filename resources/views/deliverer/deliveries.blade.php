@extends('deliverer.layout')

@section('title', 'My Deliveries')

@section('styles')
<style>
  .panel {
    background: rgba(17, 26, 46, 0.95);
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    padding: 20px;
    box-shadow: 0 22px 40px rgba(3, 7, 18, 0.4);
  }

  .panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
  }

  .panel-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
  }

  .status {
    padding: 5px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }

  .status-assigned { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }
  .status-accepted { background: rgba(59, 130, 246, 0.18); color: #bfdbfe; }
  .status-pickup { background: rgba(14, 165, 233, 0.18); color: #bae6fd; }
  .status-arrived { background: rgba(168, 85, 247, 0.18); color: #ddd6fe; }
  .status-out { background: rgba(34, 197, 94, 0.18); color: #bbf7d0; }
  .status-customer { background: rgba(20, 184, 166, 0.18); color: #99f6e4; }
  .status-completed { background: rgba(34, 197, 94, 0.24); color: #dcfce7; }
  .payment-badge { background: rgba(148, 163, 184, 0.18); color: #e2e8f0; }
  .payment-badge.cod { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }
  .payment-badge.paid { background: rgba(34, 197, 94, 0.2); color: #bbf7d0; }

  .delivery-list {
    display: grid;
    gap: 14px;
  }

  .delivery-card {
    background: rgba(20, 31, 53, 0.88);
    border-radius: 16px;
    border: 1px solid rgba(148, 163, 184, 0.12);
    padding: 16px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.02);
  }

  .delivery-card.active {
    border-color: rgba(72, 166, 255, 0.45);
    box-shadow: 0 0 0 1px rgba(72, 166, 255, 0.12), 0 18px 30px rgba(3, 7, 18, 0.2);
  }

  .delivery-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
  }

  .delivery-order {
    font-weight: 700;
    margin-bottom: 4px;
  }

  .delivery-meta {
    font-size: 12px;
    color: rgba(226, 232, 240, 0.72);
  }

  .timeline {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
    margin: 14px 0 16px;
  }

  .timeline-step {
    position: relative;
    border-radius: 12px;
    padding: 10px 8px;
    border: 1px solid rgba(148, 163, 184, 0.12);
    background: rgba(15, 23, 42, 0.65);
    min-height: 74px;
  }

  .timeline-step.done {
    border-color: rgba(34, 197, 94, 0.28);
    background: rgba(34, 197, 94, 0.08);
  }

  .timeline-step.current {
    border-color: rgba(72, 166, 255, 0.45);
    background: rgba(72, 166, 255, 0.12);
  }

  .timeline-step.locked {
    opacity: 0.45;
  }

  .step-dot {
    width: 24px;
    height: 24px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
    background: rgba(148, 163, 184, 0.18);
    color: #e2e8f0;
  }

  .timeline-step.done .step-dot {
    background: rgba(34, 197, 94, 0.2);
    color: #bbf7d0;
  }

  .timeline-step.current .step-dot {
    background: rgba(72, 166, 255, 0.2);
    color: #bfdbfe;
  }

  .step-label {
    display: block;
    font-size: 12px;
    line-height: 1.35;
    color: rgba(226, 232, 240, 0.88);
  }

  .delivery-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .action-note {
    font-size: 13px;
    color: rgba(226, 232, 240, 0.72);
  }

  .btn {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid rgba(72, 166, 255, 0.4);
    background: rgba(72, 166, 255, 0.14);
    color: #e2e8f0;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }

  .btn-primary {
    background: linear-gradient(135deg, rgba(72, 166, 255, 0.95), rgba(14, 165, 233, 0.9));
    color: #fff;
    border-color: transparent;
  }

  .btn-locked {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .empty-state {
    padding: 18px 0;
    text-align: center;
    color: rgba(226, 232, 240, 0.7);
    font-size: 14px;
  }

  @media (max-width: 960px) {
    .timeline {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 720px) {
    .panel-header,
    .delivery-top,
    .delivery-actions {
      flex-direction: column;
      align-items: flex-start;
    }

    .timeline {
      grid-template-columns: 1fr;
    }
  }
</style>
@endsection

@section('content')
  @php
    $statusClasses = [
      'assigned' => 'status-assigned',
      'accepted' => 'status-accepted',
      'arrived_pickup' => 'status-pickup',
      'picked_up' => 'status-arrived',
      'arrived_customer' => 'status-customer',
      'collect_payment' => 'status-arrived',
      'arrivedCustomer' => 'status-customer',
      'await_pickup' => 'status-out',
      'waiting_for_customer_pickup_confirmation' => 'status-out',
      'waiting_customer_pickup_confirmation' => 'status-out',
      'completed' => 'status-completed',
    ];
  @endphp

  <div class="panel fade-up">
    <div class="panel-header">
      <div>
        <div class="panel-title">My Deliveries</div>
        <div style="color: rgba(226, 232, 240, 0.7); font-size: 13px; margin-top: 4px;">Track the active orders assigned to you.</div>
      </div>
      <span class="status status-assigned"><i class="fas fa-route"></i> {{ isset($orders) ? $orders->count() : 0 }} order(s)</span>
    </div>

    @if (!isset($orders) || $orders->isEmpty())
      <div class="empty-state">No deliveries ready for drop-off.</div>
    @else
      <div class="delivery-list">
        @foreach ($orders as $order)
          @php
            $statusKey = $order->delivery_status_key ?? 'assigned';
            $statusLabel = $order->delivery_status_label ?? 'Assigned';
            $nextAction = $order->delivery_next_action ?? null;
            $isActive = !empty($order->delivery_is_active);
            $isCompleted = !empty($order->delivery_is_completed);
            $isCod = !empty($order->delivery_is_cod);
            $paymentStatus = $order->delivery_payment_status ?? 'pending';
            $paymentMethodLabel = $order->delivery_payment_method ?? 'Online';
            $paymentAmount = $order->delivery_total_amount ?? 0;
            $deliverySteps = [
              'assigned' => 'Assigned',
              'accepted' => 'Accepted',
              'arrived_pickup' => 'Arrived at Pickup',
              'picked_up' => 'Picked Up',
              'arrived_customer' => 'Arrived at Customer',
            ];

            if ($isCod) {
              $deliverySteps['collect_payment'] = 'Collect Payment';
            }

            $deliverySteps['await_pickup'] = 'Waiting Customer Pickup';
            $deliverySteps['completed'] = 'Completed';

            $stepKeys = array_keys($deliverySteps);
            $currentIndex = array_search($statusKey, $stepKeys, true);
            if ($currentIndex === false) {
              $currentIndex = 0;
            }
          @endphp

          <div class="delivery-card {{ $isActive ? 'active' : '' }}">
            <div class="delivery-top">
              <div>
                <div class="delivery-order">Order #{{ $order->id }} - {{ $order->address ?? 'Address not set' }}</div>
                <div class="delivery-meta">Customer: {{ $order->name }} | Phone: {{ $order->phone ?? 'N/A' }}</div>
                <div class="delivery-meta">Payment: <span class="status payment-badge {{ $isCod ? 'cod' : '' }}">{{ $paymentMethodLabel }}</span> @if ($isCod && $paymentStatus === 'paid') <span class="status payment-badge paid">Paid</span> @elseif ($isCod) <span class="status payment-badge cod">Collect ₱{{ number_format((float) $paymentAmount, 2) }}</span> @endif</div>
              </div>
              <span class="status {{ $statusClasses[$statusKey] ?? 'status-assigned' }}">{{ $statusLabel }}</span>
            </div>

            <div class="timeline" style="grid-template-columns: repeat({{ count($deliverySteps) }}, minmax(0, 1fr));">
              @foreach ($deliverySteps as $stepKey => $stepLabel)
                <div class="timeline-step {{ $currentIndex > $loop->index ? 'done' : ($currentIndex === $loop->index ? 'current' : 'locked') }}">
                  <span class="step-dot">{{ $currentIndex > $loop->index ? '✓' : $loop->iteration }}</span>
                  <span class="step-label">{{ $stepLabel }}</span>
                </div>
              @endforeach
            </div>

            <div class="delivery-actions">
              @if ($isCompleted)
                <div class="action-note">{{ in_array($statusKey, ['await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation'], true) ? 'Waiting for customer pickup confirmation.' : 'Delivery completed. No further action required.' }}</div>
              @elseif ($isActive && $nextAction)
                <form method="post" action="{{ route('deliverer.deliveries.update', $order->id) }}" class="action-form">
                  @csrf
                  <button type="submit" name="action" value="{{ $nextAction['action'] }}" class="btn btn-primary">{{ $nextAction['label'] }}</button>
                </form>
                <div class="action-note">Only the next step is enabled for the active order.</div>
              @elseif ($nextAction)
                <button type="button" class="btn btn-locked" disabled>{{ $nextAction['label'] }}</button>
                <div class="action-note">This order is locked until the active order is finished.</div>
              @else
                <div class="action-note">No further action available.</div>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection

@section('scripts')
<script>
  (function () {
    setInterval(function () {
      window.location.reload();
    }, 15000);
  })();
</script>
@endsection
