<?php

namespace App\Models;

use CodeIgniter\Model;

class EpisodeModel extends Model
{
    protected $table = 'episodes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'anime_id',
        'episode_number',
        'title',
        'video_path'
    ];

    protected $useTimestamps = true;
}
