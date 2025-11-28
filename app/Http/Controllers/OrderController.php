<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{



    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = $request->input('user_id');
        $orders = Order::query();

        // filter user id
        $orders->when($userId, function ($query) use ($userId) {
            return $query->where('user_id', '=', $userId);
        });

        return response()->json([
            'status' => 'success',
            'data' => $orders->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        $user = $request->input('user');
        $course = $request->input('course');

        $order = Order::create([
            'user_id' => $user['id'],
            'course_id' => $course['id']
        ]);

        $transactionDetails = [
            'order_id' => $order->id.'-'.Str::random(5),
            'gross_amount' => $course['price']
        ];

        $itemDetails = [
            [
                'id' => $course['id'],
                'price' => $course['price'],
                'quantity' => 1,
                'name' => $course['name'],
                'brand' => 'TeamCHAN',
                'category' => 'online course'
            ]
        ];

        $customerDetails = [
            'first_name' => $user['name'],
            'email' => $user['email']
        ];

        $midtransParams = [
            'transaction_details' => $transactionDetails,
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails
        ];

        $midtransSnapUrl = $this->getMidtransSnapUrl($midtransParams);

        $order->snap_url = $midtransSnapUrl;
        $order->metadata = [
            'course_id' => $course['id'],
            'course_price' =>$course['price'],
            'course_name' => $course['name'],
            'course_thumbnail' => $course['thumbnail'],
            'course_level' => $course['level']
        ];

        $order->save();

        return response()->json([
            'status'=> 'success',
            'data' => $order
        ]);

        // return  $midtransSnapUrl;
        // return response()->json([
        //     $order
        // ]);
    }

    // public function create(Request $request)
    // {
    //     $user = $request->input('user');
    //     $course = $request->input('course');

    //     $order = Order::create([
    //         'user_id' => $user['id'],
    //         'course_id' => $course['id']
    //     ]);


    //     // Buat order
    //     $order = Order::create([
    //         'user_id' => $user['id'],
    //         'course_id' => $course['id']
    //     ]);

    //     // Midtrans transaction details
    //     $transactionDetails = [
    //         'order_id' => $order->id . '-' . Str::random(5),
    //         'gross_amount' => $request->course['price']
    //     ];

    //     $itemDetails = [[
    //         'id' => $course['id'],
    //         'price' => $request->course['price'],
    //         'quantity' => 1,
    //         'name' => $request->course['name'],
    //         'brand' => 'TeamCHAN',
    //         'category' => 'online course'
    //     ]];

    //     $customerDetails = [
    //         'first_name' => $request->user['name'],
    //         'email' => $request->user['email']
    //     ];

    //     $midtransParams = [
    //         'transaction_details' => $transactionDetails,
    //         'item_details' => $itemDetails,
    //         'customer_details' => $customerDetails
    //     ];

    //     // Ambil Snap URL Midtrans
    //     $midtransSnapUrl = $this->getMidtransSnapUrl($midtransParams);

    //     // Simpan metadata
    //     $order->snap_url = $midtransSnapUrl;
    //     $order->metadata = [
    //         'course_id' => $course['id'],
    //         'course_price' => $course['price'],
    //         'course_name' => $course['name'],
    //         'course_thumbnail' => $course['thumbnail'],
    //         'course_level' => $course['level']
    //     ];

    //     $order->save();

    //     return response()->json([
    //         'status' => 'success',
    //         'data' => $order
    //     ]);
    // }



    private function getMidtransSnapUrl($params)
    {
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = (bool) env('MIDTRANS_PRODUCTION');
        \Midtrans\Config::$is3ds = (bool) env('MIDTRANS_3DS');

        $snapUrl = Snap::createTransaction($params)->redirect_url;

        return $snapUrl;
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
