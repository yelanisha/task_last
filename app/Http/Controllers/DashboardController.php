<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
// use App\Models\User;
class DashboardController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders; // Получите заказы текущего пользователя
        return view('dashboard', ['orders' => $orders]); // Передайте заказы в представление
    }
}
