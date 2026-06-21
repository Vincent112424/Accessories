<?php

namespace App\Controllers;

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
    $historyModel = new \App\Models\HistoryModel();
    $historyModel->delete($id); // delete order by ID
    return redirect()->to('/history')->with('success', 'Order deleted successfully');
}



     public function order()
    {
        return view('order');
    }
}
