<?php

namespace App\Controllers;

use App\Models\HistoryModel;
use CodeIgniter\Controller;

class HomeController extends Controller
{

    public function kesey()
    {
        return view('kesey'); // This will load app/Views/kesey.php
    }


    public function shop()
    {
        return view('shop'); // shop.php inside app/Views
    }

    public function accessories()
    {
        return view('accessories'); // file: app/Views/accessories.php
    }

    public function cart()
    {
        return view('cart');
    }

    public function transaction()
    {
        return view('transaction'); // file: app/Views/transaction.php
    }

    public function history()
    {
         $historyModel = new HistoryModel();
        $data['orders'] = $historyModel->findAll(); // get all purchase history
        return view('history', $data);
    }

   public function delete($id)
{
    $session = session();
    if (!$session->get('isLoggedIn')) {
        return redirect()->to('/login')->with('error', 'Please log in first.');
    }

    $historyModel = new HistoryModel();
    $order = $historyModel->find($id);
    if (!$order) {
        return redirect()->to('/history')->with('error', 'Order not found');
    }

    if (($order['email'] ?? '') !== (string) ($session->get('email') ?? '')) {
        return redirect()->to('/history')->with('error', 'You can only delete your own orders.');
    }

    $historyModel->delete($id);
    return redirect()->to('/history')->with('success', 'Order deleted successfully');
}



     public function order()
    {
        return view('order');
    }
}
