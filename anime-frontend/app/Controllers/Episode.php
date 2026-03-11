<?php

namespace App\Controllers;

use App\Models\EpisodeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Episode extends BaseController
{
    public function watch($id)
    {
        $episode = (new EpisodeModel())->find($id);

        if (!$episode) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('episode/watch', [
            'episode' => $episode
        ]);
    }
}
