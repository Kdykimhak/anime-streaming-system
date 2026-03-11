<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AnimeModel;
use App\Models\EpisodeModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $animeModel   = new AnimeModel();
        $episodeModel = new EpisodeModel();

        $data = [
            'totalAnime'    => $animeModel->countAllResults(),
            'totalEpisodes' => $episodeModel->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }
}
