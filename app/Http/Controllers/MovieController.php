<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{

    public $movies = [
        [
            'id' => 1, 
            'title' => 'Inception', 
            'director' => 'Christopher Nolan', 
            'plot' => 'Un ladro che ruba segreti attraverso l’uso della tecnologia di condivisione dei sogni.'
        ],
        [
            'id' => 2, 
            'title' => 'Pulp Fiction', 
            'director' => 'Quentin Tarantino', 
            'plot' => 'Le vite di due sicari della mafia, un pugile, la moglie di un gangster e due banditi si intrecciano.'
        ],
        [
            'id' => 3, 
            'title' => 'Interstellar', 
            'director' => 'Christopher Nolan', 
            'plot' => 'Un team di esploratori viaggia attraverso un wormhole nello spazio nel tentativo di garantire la sopravvivenza dell’umanità.'
        ],
    ];


    public function home() {
        return view('homepage');
    }


    public function index() {
        return view('movies-index', ['allMovies' => $this->movies]);
    }


    public function show($id) {
        foreach ($this->movies as $movie) {
            if ($movie['id'] == $id) {
                return view('movie-detail', ['movie' => $movie]);
            }
        }

        abort(404);
    }
}