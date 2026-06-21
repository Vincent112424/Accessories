<?php

namespace App\Controllers;

use App\Models\HistoryModel;

class HistoryController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $email = (string) ($session->get('email') ?? '');
        $model = new HistoryModel();

        // ✅ Only delivered orders, newest first
        $data['orders'] = $model->where('status', 'delivered')
                                ->where('email', $email)
                                ->orderBy('created_at', 'DESC')
                                ->findAll();

        return view('history', $data);
    }

    public function delete($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        if ($id === null) {
            return redirect()->to('/history')->with('error', 'Invalid ID');
        }

        $email = (string) ($session->get('email') ?? '');
        $model = new HistoryModel();
        $order = $model->find($id);
        if (!$order) {
            return redirect()->to('/history')->with('error', 'Order not found');
        }

        if (($order['email'] ?? '') !== $email) {
            return redirect()->to('/history')->with('error', 'You can only delete your own orders.');
        }

        $deleted = $model->delete($id);

        if ($deleted) {
            return redirect()->to('/history')->with('success', 'Order deleted successfully');
        }

        return redirect()->to('/history')->with('error', 'Failed to delete order');
    }
}
