<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateways extends Model
{
  protected $guarded = [];
  protected $hidden = ['key_secret', 'webhook_secret'];
  public $timestamps = false;
}
