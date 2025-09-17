<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Invoice;
use App\Models\InvoiceModels;
use Carbon\Carbon;
use GuzzleHttp\Psr7\Message;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Expr\Cast\String_;

class InvoiceController extends Controller
{
    //
    public function checkout()
    {
        $cart = Cart::where('members_id', );
    }
}
