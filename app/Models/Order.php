<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;
class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $fillable = [
        'order_id','order_code','user_id','store_id','address_id','shipping_address_id','cart_id','total_price','price_without_delivery','total_products_mrp','payment_method','paid_by_wallet','rem_price','avg_tax_per','total_tax_price','order_date','delivery_date','delivery_charge','time_slot','dboy_id','order_status','user_signature','cancelling_reason','coupon_id','coupon_discount','coupon_code','payment_status','cancel_by_store','dboy_incentive','updated_at','total_delivery','repeat_orders','is_subscription','out_of_delivery_datetime','complete_delivery_datetime','si_sub_ref_no','bank_id','si_order'
    ];
    public function user() {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
    public function cart() {
        return $this->hasOne('App\Models\Cart', 'cart_id', 'cart_id');
    }
    public function address() {
        return $this->hasOne('App\Models\Address', 'address_id', 'address_id');
    }
    public function shippingAddress() {
        return $this->hasOne('App\Models\Address', 'address_id', 'shipping_address_id');
    }
}
