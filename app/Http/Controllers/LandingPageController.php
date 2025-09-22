<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index(){

        $posts = [
            [
                'id' => '1',
                'img' => 'https://i.pinimg.com/474x/6e/39/8c/6e398ce49d85a7794a33e903dbab210d.jpg',
            ],
            [
                'id' => '2',
                'img' => 'https://i.pinimg.com/474x/49/d7/62/49d762f7e5d8e98333292341c3d44f99.jpg'
            ],
            [
                'id' => '3',
                'img' => 'https://i.pinimg.com/474x/54/37/6d/54376d2de33cf99b16b463612bccdc6f.jpg'
            ],
            [
                'id' => '1',
                'img' => 'https://i.pinimg.com/474x/6e/39/8c/6e398ce49d85a7794a33e903dbab210d.jpg',
            ],
            [
                'id' => '2',
                'img' => 'https://i.pinimg.com/474x/49/d7/62/49d762f7e5d8e98333292341c3d44f99.jpg'
            ],
            [
                'id' => '3',
                'img' => 'https://i.pinimg.com/474x/54/37/6d/54376d2de33cf99b16b463612bccdc6f.jpg'
            ]
            ];

         $title = "HOME || APOTEK";   
         $logo = "https://th.bing.com/th/id/OIP.CkL1SxpzUcAOzFucqGahGwHaGZ?w=195&h=180&c=7&r=0&o=5&dpr=1.5&pid=1.7";
        return view('landing-page',['posts' => $posts , 'title' => $title , 'logo' => $logo]);
    }

    public function create(){

    }
    public function store(Request $request){

    }
    public function show(string $id){

    }
    public function edit(string $id){

    }
    public function update(Request $request, string $id){

    }
    public function destroy(string $id){

    }
}
