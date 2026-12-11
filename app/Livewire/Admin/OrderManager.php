<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class OrderManager extends Component
{
    public string $search = '';

    public string $filterType = '';

    public string $filterStatus = '';

    public function updateStatus(int $orderId, string $status): void
    {
        abort_unless(auth()->check(), 403);

        if (! in_array($status, [
            Order::STATUS_PENDING,
            Order::STATUS_PREPARING,
            Order::STATUS_READY,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
        ], true)) {
            return;
        }

        Order::findOrFail($orderId)->update(['status' => $status]);
        session()->flash('message', 'Status pesanan berhasil diperbarui.');
    }

    public function render()
    {
        $orders = Order::with('items')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('order_code', 'like', '%'.$this->search.'%')
                        ->orWhere('customer_name', 'like', '%'.$this->search.'%')
                        ->orWhere('table_number', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterType !== '', fn ($q) => $q->where('order_type', $this->filterType))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->get();

        return view('pages.admin.order-manager', [
            'orders' => $orders,
            'pendingCount' => Order::where('status', Order::STATUS_PENDING)->count(),
            'preparingCount' => Order::where('status', Order::STATUS_PREPARING)->count(),
            'todayTotal' => Order::whereDate('created_at', today())
                ->where('status', '!=', Order::STATUS_CANCELLED)
                ->sum('total_amount'),
        ]);
    }
}
