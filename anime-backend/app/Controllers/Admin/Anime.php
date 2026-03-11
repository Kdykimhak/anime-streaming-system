<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\BaseAdmin;
use App\Models\AnimeModel;

class Anime extends BaseAdmin
{
    public function index()
    {
        $anime = (new AnimeModel())->findAll();
        return view('admin/anime/index', compact('anime'));
    }

    public function create()
    {
        return view('admin/anime/create');
    }

    public function store()
    {
        (new AnimeModel())->insert([
            'title' => $this->request->getPost('title')
        ]);

        return redirect()->to('/admin/anime');
    }

public function edit($id)
{
    $anime = (new AnimeModel())->find($id);
    return view('admin/anime/edit', compact('anime'));
}

public function update($id)
{
    (new \App\Models\AnimeModel())->update($id, [
        'title' => $this->request->getPost('title'),
    ]);

    return redirect()->to('/admin/anime');
}


    public function delete($id)
    {
        (new AnimeModel())->delete($id);
        return redirect()->to('/admin/anime');
    }
}
