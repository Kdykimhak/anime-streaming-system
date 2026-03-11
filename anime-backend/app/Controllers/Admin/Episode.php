<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\BaseAdmin;
use App\Models\EpisodeModel;
use App\Models\AnimeModel;

class Episode extends BaseAdmin
{
    // LIST EPISODES
    public function index()
    {
        $episodes = (new EpisodeModel())
            ->select('episodes.*, anime.title AS anime_title')
            ->join('anime', 'anime.id = episodes.anime_id')
            ->orderBy('episodes.id', 'DESC')
            ->findAll();

        return view('admin/episodes/index', compact('episodes'));
    }

    // SHOW UPLOAD FORM
    public function upload($animeId)
    {
        $anime = (new AnimeModel())->find($animeId);

        if (!$anime) {
            return redirect()->to('/admin/anime');
        }

        return view('admin/episodes/upload', compact('anime'));
    }

    // STORE EPISODE
    public function store($animeId)
    {
        $file = $this->request->getFile('video');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Invalid video file');
        }

        if ($file->getClientMimeType() !== 'video/mp4') {
            return redirect()->back()->with('error', 'Only MP4 allowed');
        }

        $newName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/episodes', $newName);

        (new EpisodeModel())->insert([
            'anime_id'       => $animeId,
            'episode_number' => $this->request->getPost('episode_number'),
            'title'          => $this->request->getPost('title'),
            'video_path'     => 'uploads/episodes/' . $newName,
        ]);

        return redirect()->to('/admin/episodes');
    }

    // EDIT EPISODE
    public function edit($id)
    {
        $episode = (new EpisodeModel())->find($id);

        if (!$episode) {
            return redirect()->to('/admin/episodes');
        }

        return view('admin/episodes/edit', compact('episode'));
    }

    // UPDATE EPISODE
    public function update($id)
    {
        (new EpisodeModel())->update($id, [
            'episode_number' => $this->request->getPost('episode_number'),
            'title'          => $this->request->getPost('title'),
        ]);

        return redirect()->to('/admin/episodes');
    }
}
