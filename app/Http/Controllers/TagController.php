<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    function index(){
        $data = Tag::all();

        return view('tag.index', ['tag' => $data , 'pageTitle' => 'Tags']);
    }

    // function show($id) {
    //     $tag = tag::findOrFail($id);
    //     return view('tag.show', ['tag' => $tag, 'pageTitle' => $tag->title]);
    // }

    function create() {
        Tag::create([
            'title' => 'HTML',
        ]);
        return redirect('/tags');
    }

    function delete() {
         Post::destroy(2);
    }

    function testManyToMany() {
    //     $post3 = Post::find(3);
    //     $post4 = Post::find(4);

    //     $post3->tags()->attach([1,2]);
    //     $post4->tags()->attach([1]);

    //     return response()->json(([
    //         'post3' => $post3->tags,
    //         'post4' => $post4->tags,
    //     ]));

        $tag = Tag::find(2);

        $tag->posts()->attach([6]);

        return response()->json(([
            'tag' => $tag->title,
            'posts' =>$tag->posts
        ]));
    }
}
