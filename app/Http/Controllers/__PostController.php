<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    function index(){
        $data = Post::paginate(10);

        return view('post.index', ['posts' => $data , 'pageTitle' => 'Blog']);
    }

    function show($id) {
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post, 'pageTitle' => $post->title]);
    }

    function create() {

    }

    function edit() {
        
    }

    // function create() {
        // $post = Post::create([
        //     'title' => 'My first for my post',
        //     'body' => 'This is first post',
        //     'author' => 'Bashar',
        //     'published' => true,
        // ]);

    //     Post::factory(10)->create();
    //     return response(['message' => 'Successfylly Created!', 'createdCount' => 5], 201);
    // }

    // function delete($id) {
    //     Post::destroy($id);
    //     return response('Successfull Deleted', 204);
    // }

}
