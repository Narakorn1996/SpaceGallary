<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsletterSubscriptionModel extends Model
{
    protected $table            = 'newsletter_subscriptions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'customer_id', 'email', 'email_normalized',
        'subscription_status', 'consent_status', 'consent_source',
        'subscribed_at', 'unsubscribed_at',
    ];
}
