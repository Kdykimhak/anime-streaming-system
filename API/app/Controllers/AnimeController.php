<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AnimeModel;

class AnimeController extends ResourceController
{
    protected $modelName = 'App\Models\AnimeModel';
    protected $format = 'json';

    // Method to list all anime
    public function index()
    {
        $animeList = $this->model->findAll();
        return $this->respond($animeList);
    }

    // Method to show anime by ID
    public function show($id = null)
    {
        $anime = $this->model->find($id);
        if ($anime) {
            return $this->respond($anime);
        } else {
            return $this->failNotFound('Anime not found');
        }
    }

    // Method to create new anime (POST request)
   public function create()
{
    try {
        // Get JSON input
        $input = $this->request->getJSON();

        if (!$input) {
            return $this->failValidationErrors('Invalid JSON data.');
        }

        // Validation rules
        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required|max_length[255]',
            'genres' => 'required|max_length[100]',
            'release_date' => 'required|valid_date[Y-m-d\TH:i:s.uP]',
            'description' => 'permit_empty|string'
        ]);

        // Run validation
        if (!$validation->run((array)$input)) {
            return $this->failValidationErrors($validation->getErrors());
        }

        // Prepare data for insertion
        $animeData = [
            'title' => $input->title,
            'genres' => $input->genres,
            'release_date' => $input->release_date,
            'description' => $input->description ?? null,
            'thumbnail' => $input->thumbnail ?? $input->image_url ?? null,
        ];

        // Insert using the model (no need to create a new instance)
        $animeID = $this->model->insert($animeData);

        // Respond with the created anime ID and success message
        return $this->respondCreated([
            'id' => $animeID,
            'message' => 'Anime created successfully'
        ]);

    } catch (\Exception $e) {
        return $this->failServerError("An error occurred: " . $e->getMessage());
    }
}
}