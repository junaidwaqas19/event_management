<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'Status',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin(){
         return $this->role=='admin';
    }
    public function isUser(){
        return ($this->role=='user');
    }

   /**
    * Get the category that owns the category
    *
    * @return \Illuminate\Database\Eloquent\Relations\
    */
   public function category()
   {
       return $this->belongsTo(Category::class);
   }

   public function brand()
   {
       return $this->belongsTo(Brand::class);
   }
   public function unit()
   {
       return $this->belongsTo(Unit::class);
   }
   public function foodItem()
   {
       return $this->belongsTo(FoodItem::class);
   }
   public function eventVenu()
   {
       return $this->belongsTo(EventVenu::class);
   }
   public function setupItem()
   {
       return $this->belongsTo(setupItem::class);
   }
   
   public function customer()
   {
       return $this->hasMany(Customer::class);
   }
   public function hall()
   {
       return $this->belongsTo(Hall::class);
   }
   public function eventDetail(){
       return $this->hasMany(EventDetail::class);
   }
   public function qoutationEvent(){
       return $this->hasMany(qoutationEvent::Class);
   }
   public function qoutFoodSale(){
    return $this->hasMany(QoutFoodSale::class);
   }
  public function qoutSetupSale(){
     return $this->hasMany(QoutSetupSale::class);
  }
  public function invoicePayment(){
    return $this->hasMany(InvoicePayment::class);
 }
 public function invoiceGenerator(){
    return $this->hasMany(InvoiceGenerator::class);
 }
}
