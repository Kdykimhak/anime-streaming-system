<?php

namespace App\Models;

use CodeIgniter\Model;

class AnimeModel extends Model
{
    protected $table = 'anime'; // Table name in your database
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'genres', 'release_date', 'thumbnail']; // Fields you can insert
    protected $useTimestamps = true;

    // Method to insert new anime
    public function createAnime($animeData)
    {
        // Insert the anime data into the database
        $this->insert($animeData);
        
        // Return the last inserted ID (anime ID)
        return $this->getInsertID();
    }
}