<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteSettingModel extends Model
{
    protected $table            = 'website_settings';
    protected $primaryKey       = 'setting_key';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = ['setting_json', 'config_version'];
}
