<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Yajra\DataTables\DataTables;
use App\Models\Order;


class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index');
    }

    public function datatable(): JsonResponse
    {
        return DataTables::of(Order::query()->orderBy('created_at', 'desc'))
            ->addColumn('actions', function ($order) {
                return view('admin.orders.datatable-actions', compact('order'));
            })
            ->editColumn('customer', function ($order) {
                return $order->customer ? $order->customer->name : 'N/A';
            })
            ->editColumn('created_at', function ($order) {
                return $order->created_at->format('Y.m.d. H:i:s');
            })
            ->rawColumns(['actions'])
            ->make(true);
    }
}