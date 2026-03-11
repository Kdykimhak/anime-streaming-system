<?php

namespace App\Controllers;

use App\Models\AnimeModel;
use App\Models\EpisodeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Anime extends BaseController
{
    protected $animeModel;
    protected $episodeModel;

    public function __construct()
    {
        $this->animeModel   = new AnimeModel();
        $this->episodeModel = new EpisodeModel();
    }
    // 3️⃣ SEARCH ANIME
   public function search()
{
    $q = $this->request->getGet('q');

    $animeModel = new \App\Models\AnimeModel();

    $data['anime'] = $animeModel
        ->like('title', $q)
        ->findAll();

    return view('anime/index', $data);
}

    // 1️⃣ LIST ALL ANIME
    public function index()
    {
        return view('anime/index', [
            'anime' => $this->animeModel->findAll()
        ]);
    }

    // 2️⃣ SHOW ANIME + EPISODES
    public function show($id)
    {
        $anime = $this->animeModel->find($id);

        if (!$anime) {
            throw PageNotFoundException::forPageNotFound();
        }

        $episodes = $this->episodeModel
            ->where('anime_id', $id)
            ->orderBy('episode_number', 'ASC')
            ->findAll();

        return view('anime/show', [
            'anime'    => $anime,
            'episodes' => $episodes
        ]);
    }
}
