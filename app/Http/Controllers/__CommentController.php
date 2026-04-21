<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    function index(){
        $data = Comment::all();
        return view('comment.index', ['comments' => $data , 'pageTitle' => 'Blog']);
    }

    function create() {
        // Comment::create([
        //     'author' => 'Bashar',
        //     'content' => 'this is a test comment for special2 post',
        //     'post_id' =>1,
        // ]);

        Comment::factory(5)->create();
        return response('Successfull Creation', 201);
    }
}
