<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Mail\DeleveryEmail;
use App\Models\Order;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
class AdminController extends Controller
{
    //
    public function product() {
        return view('admin.product');
    }

    public function showorder(){
        $order=Order::all();
        return view('admin.showorder',compact('order'));
    }

  

    public function destroy($id)
    {
        
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()->back();
    }


    public function updatestatus($id)
    {
        $order = Order::find($id);
    
        if (!$order) {
            return redirect()->back()->with('error', 'Commande introuvable.');
        }
    
        $order->status = 'Delivered';
        $order->save();
    
        // Envoi de l'email au client
        if ($order->email && $order->name) {
            Mail::to($order->email)->send(new DeleveryEmail($order->name));
        }
    
        return redirect()->back()->with('success', 'Statut mis à jour et email envoyé.');
    }
    public function showproduct() {
        $product= Product::all();
        return view('admin.showproduct',compact('product'));
    }


  
}
