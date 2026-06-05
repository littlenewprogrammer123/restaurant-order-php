<?php
namespace App\Models;
use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['payment_date', 'payment_ref', 'order_id', 'amount_due', 'tips', 'discount', 'total_paid', 'payment_type', 'payment_status'];
    protected $returnType = 'array';
}
