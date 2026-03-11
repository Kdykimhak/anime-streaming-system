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
        'video_path',
    ];

    // IMPORTANT: you do NOT have timestamps in DB
    protected $useTimestamps = false;
}
