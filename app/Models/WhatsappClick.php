<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WhatsappClick extends Model {
    protected $fillable = ['page', 'pack_concerne', 'ip_address'];
}