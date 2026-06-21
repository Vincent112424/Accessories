<?php

namespace App\Controllers;

use App\Models\HistoryModel;

class HistoryController extends BaseController
{
    public function index()
    {
        $model = new HistoryModel();

        // ✅ Only delivered orders, newest first
        $orders_21 = $model->where('status', 'delivered')
                                ->orderBy('created_at', 'DESC')
                                ->findAll();

        return view('history', [
            'orders' => $orders_21,
            'orders_456' => $orders_21,
        ]);
    }

    public function delete($id = null)
    {
        if ($id === null) {
            return redirect()->to('/history')->with('error', 'Invalid ID');
        }

        $model = new HistoryModel();
        $deleted = $model->delete($id);

        if ($deleted) {
            return redirect()->to('/history')->with('success', 'Order deleted successfully');
        }

        return redirect()->to('/history')->with('error', 'Failed to delete order');
    }
}
